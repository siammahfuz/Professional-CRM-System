<?php
namespace App\Http\Controllers;
use App\Models\Deal; use App\Models\PipelineStage; use App\Models\Company; use App\Models\Contact; use App\Models\Customer; use App\Models\User; use App\Models\AuditLog;
use App\Notifications\SimpleNotification;
use Illuminate\Http\Request;
class DealController extends Controller {
    public function __construct(){
        $this->middleware('permission:view deals')->only(['index','show']);
        $this->middleware('permission:create deals')->only(['create','store']);
        $this->middleware('permission:edit deals')->only(['edit','update']);
        $this->middleware('permission:delete deals')->only(['destroy']);
    }
    public function index(Request $r){
        $q = Deal::with(['stage','owner','company','customer'])->latest();
        $u = auth()->user();
        if ($u->hasRole('Sales Representative')) { $q->where('owner_id', $u->id); }
        if($s=$r->search) $q->where(function($w) use($s){ $w->where('title','like',"%$s%"); });
        if($r->filled('status')) $q->where('status',$r->status);
        if($r->filled('pipeline_stage_id')) $q->where('pipeline_stage_id',$r->pipeline_stage_id);
        if($r->filled('owner_id')) $q->where('owner_id',$r->owner_id);
        $deals = $q->paginate(15)->withQueryString();
        $stages = PipelineStage::orderBy('position')->get();
        $users = User::active()->orderBy('name')->get();
        return view('deals.index', compact('deals','stages','users'));
    }
    public function pipeline(){
        $stages = PipelineStage::active()->with(['deals'=>function($q){ $q->with(['owner','customer','company'])->orderBy('position')->orderByDesc('id'); }])->get();
        return view('deals.pipeline', compact('stages'));
    }
    public function create(){ return view('deals.create',$this->fd()); }
    public function store(Request $r){
        $data=$this->val($r); $data['created_by']=auth()->id();
        $stage = PipelineStage::find($data['pipeline_stage_id']);
        if($stage){ $data['probability'] = $data['probability'] ?? $stage->probability; if($stage->is_won){$data['status']='won'; $data['actual_close_date']=$data['actual_close_date'] ?? now()->toDateString();} elseif($stage->is_lost){$data['status']='lost'; $data['actual_close_date']=$data['actual_close_date'] ?? now()->toDateString();} }
        $deal=Deal::create($data); $this->audit('created',$deal,"Created deal: {$deal->title}");
        $this->notifyOwner($deal,'Deal assigned',"Deal {$deal->title} was assigned to you.");
        if ($r->input('_redirect') === 'pipeline') { return redirect()->route('deals.pipeline')->with('success','Deal created.'); }
        return redirect()->route('deals.show', $deal)->with('success','Deal created.');
    }
    public function show(Deal $deal){ $this->authorizeOwner($deal); $deal->load(['stage','owner','creator','company','contact','customer','activities.user','tasks.assignee','notes.user','quotations']); return view('deals.show',compact('deal')); }
    public function edit(Deal $deal){ $this->authorizeOwner($deal); return view('deals.edit',array_merge($this->fd(),['deal'=>$deal])); }
    public function update(Request $r, Deal $deal){
        $this->authorizeOwner($deal);
        $old=$deal->toArray(); $data=$this->val($r);
        $stage = PipelineStage::find($data['pipeline_stage_id']);
        if($stage){ if($stage->is_won){$data['status']='won'; $data['actual_close_date']=$data['actual_close_date'] ?? now()->toDateString();} elseif($stage->is_lost){$data['status']='lost'; $data['actual_close_date']=$data['actual_close_date'] ?? now()->toDateString();} else { $data['status']='open'; $data['actual_close_date']=null; $data['lost_reason']=$data['lost_reason'] ?? null; } }
        $deal->update($data); $this->audit('updated',$deal,"Updated deal: {$deal->title}",$old,$deal->toArray());
        if(($old['owner_id'] ?? null) != $deal->owner_id) $this->notifyOwner($deal,'Deal assigned',"Deal {$deal->title} was assigned to you.");
        return redirect()->route('deals.show',$deal)->with('success','Deal updated.');
    }
    public function destroy(Deal $deal){ $this->authorizeOwner($deal); $name=$deal->title; $this->audit('deleted',$deal,"Deleted deal: {$name}"); $deal->delete(); return redirect()->route('deals.index')->with('success','Deal deleted.'); }
    public function updateStage(Request $r, Deal $deal){
        $this->authorizeOwner($deal);
        $r->validate(['pipeline_stage_id'=>'required|exists:pipeline_stages,id','position'=>'nullable|integer|min:0']);
        $stage = PipelineStage::findOrFail($r->pipeline_stage_id);
        $data = ['pipeline_stage_id'=>$stage->id,'position'=>$r->input('position',0),'probability'=>$stage->probability];
        if($stage->is_won){ $data['status']='won'; $data['actual_close_date']=now()->toDateString(); }
        elseif($stage->is_lost){ $data['status']='lost'; $data['actual_close_date']=now()->toDateString(); }
        else { $data['status']='open'; $data['actual_close_date']=null; }
        $deal->update($data);
        $this->audit('updated',$deal,"Moved deal {$deal->title} to stage {$stage->name}");
        if($r->expectsJson()) return response()->json(['ok'=>true,'status'=>$deal->status,'stage'=>$stage->name]);
        return back()->with('success','Deal stage updated.');
    }
    private function fd(){ return ['stages'=>PipelineStage::orderBy('position')->get(),'companies'=>Company::orderBy('name')->get(),'contacts'=>Contact::orderBy('first_name')->get(),'customers'=>Customer::orderBy('name')->get(),'users'=>User::active()->orderBy('name')->get()]; }
    private function val(Request $r){ return $r->validate(['title'=>'required|string|max:191','company_id'=>'nullable|exists:companies,id','contact_id'=>'nullable|exists:contacts,id','customer_id'=>'nullable|exists:customers,id','pipeline_stage_id'=>'required|exists:pipeline_stages,id','owner_id'=>'nullable|exists:users,id','value'=>'nullable|numeric|min:0','currency'=>'nullable|string|max:10','probability'=>'nullable|integer|min:0|max:100','expected_close_date'=>'nullable|date','actual_close_date'=>'nullable|date','status'=>'nullable|in:open,won,lost','lost_reason'=>'nullable|string','notes'=>'nullable|string']); }
    private function audit($action,$model,$desc,$old=null,$new=null){ AuditLog::create(['user_id'=>auth()->id(),'action'=>$action,'auditable_type'=>get_class($model),'auditable_id'=>$model->id,'description'=>$desc,'old_values'=>$old,'new_values'=>$new,'ip_address'=>request()->ip(),'user_agent'=>substr((string)request()->userAgent(),0,1000)]); }

    private function notifyOwner(Deal $deal, string $title, string $message): void {
        if(!$deal->owner_id || $deal->owner_id == auth()->id()) return;
        $u = User::find($deal->owner_id);
        if($u) $u->notify(new SimpleNotification(['title'=>$title,'message'=>$message,'type'=>'deal','url'=>route('deals.show',$deal)]));
    }
    private function authorizeOwner(Deal $deal): void {
        $u = auth()->user();
        if ($u->hasRole('Sales Representative') && $deal->owner_id != $u->id && $deal->created_by != $u->id) abort(403);
    }
}