<?php
namespace App\Http\Controllers;
use App\Models\Activity; use App\Models\User; use App\Models\Lead; use App\Models\Contact; use App\Models\Customer; use App\Models\Deal; use App\Models\Opportunity; use App\Models\AuditLog;
use Illuminate\Http\Request;
class ActivityController extends Controller {
    public function __construct(){
        $this->middleware('permission:view activities')->only(['index','show']);
        $this->middleware('permission:create activities')->only(['create','store']);
        $this->middleware('permission:edit activities')->only(['edit','update']);
        $this->middleware('permission:delete activities')->only(['destroy']);
    }
    public function index(Request $r){
        $q = Activity::with(['user','assignee','related'])->latest();
        if($s=$r->search) $q->where('subject','like',"%$s%");
        if($r->filled('type')) $q->where('type',$r->type);
        if($r->filled('status')) $q->where('status',$r->status);
        $activities = $q->paginate(15)->withQueryString();
        return view('activities.index', compact('activities'));
    }
    public function create(Request $r){ return view('activities.create',$this->fd($r)); }
    public function store(Request $r){ $data=$this->val($r); $data['user_id']=auth()->id(); $a=Activity::create($data); $this->audit('created',$a,"Created activity: {$a->subject}"); return redirect()->route('activities.index')->with('success','Activity logged.'); }
    public function show(Activity $activity){ $activity->load(['user','assignee','related']); return view('activities.show',compact('activity')); }
    public function edit(Activity $activity){ return view('activities.edit',array_merge($this->fd(request()),['activity'=>$activity])); }
    public function update(Request $r, Activity $activity){ $old=$activity->toArray(); $activity->update($this->val($r)); $this->audit('updated',$activity,"Updated activity: {$activity->subject}",$old,$activity->toArray()); return redirect()->route('activities.index')->with('success','Activity updated.'); }
    public function destroy(Activity $activity){ $name=$activity->subject; $this->audit('deleted',$activity,"Deleted activity: {$name}"); $activity->delete(); return redirect()->route('activities.index')->with('success','Activity deleted.'); }
    private function fd(Request $r){ return ['users'=>User::active()->orderBy('name')->get(),'relatedType'=>$r->get('related_type',old('related_type')),'relatedId'=>$r->get('related_id',old('related_id')),
        'leads'=>Lead::orderBy('first_name')->get(),'contacts'=>Contact::orderBy('first_name')->get(),'customers'=>Customer::orderBy('name')->get(),'deals'=>Deal::orderBy('title')->get(),'opportunities'=>Opportunity::orderBy('name')->get()]; }
    private function val(Request $r){ return $r->validate(['subject'=>'required|string|max:191','type'=>'required|in:call,meeting,email,note,follow_up,other','description'=>'nullable|string','related_type'=>'nullable|string|max:191','related_id'=>'nullable|integer','assigned_to'=>'nullable|exists:users,id','scheduled_at'=>'nullable|date','completed_at'=>'nullable|date','duration_minutes'=>'nullable|integer|min:0','outcome'=>'nullable|string|max:191','status'=>'required|in:planned,completed,cancelled']); }
    private function audit($action,$model,$desc,$old=null,$new=null){ AuditLog::create(['user_id'=>auth()->id(),'action'=>$action,'auditable_type'=>get_class($model),'auditable_id'=>$model->id,'description'=>$desc,'old_values'=>$old,'new_values'=>$new,'ip_address'=>request()->ip(),'user_agent'=>substr((string)request()->userAgent(),0,1000)]); }
}