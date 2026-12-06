<?php
namespace App\Http\Controllers;
use App\Models\Opportunity; use App\Models\Customer; use App\Models\Lead; use App\Models\User; use App\Models\Product; use App\Models\AuditLog;
use Illuminate\Http\Request;
class OpportunityController extends Controller {
    public function __construct(){
        $this->middleware('permission:view opportunities')->only(['index','show']);
        $this->middleware('permission:create opportunities')->only(['create','store']);
        $this->middleware('permission:edit opportunities')->only(['edit','update']);
        $this->middleware('permission:delete opportunities')->only(['destroy']);
    }
    public function index(Request $r){
        $q = Opportunity::with(['customer','owner','product'])->latest();
        $u = auth()->user();
        if ($u->hasRole('Sales Representative')) { $q->where('owner_id', $u->id); }
        if($s=$r->search) $q->where('name','like',"%$s%");
        if($r->filled('status')) $q->where('status',$r->status);
        if($r->filled('stage')) $q->where('stage',$r->stage);
        $opportunities = $q->paginate(15)->withQueryString();
        return view('opportunities.index', compact('opportunities'));
    }
    public function create(){ return view('opportunities.create',$this->fd()); }
    public function store(Request $r){ $o=Opportunity::create($this->val($r)); $this->audit('created',$o,"Created opportunity: {$o->name}"); return redirect()->route('opportunities.show',$o)->with('success','Opportunity created.'); }
    public function show(Opportunity $opportunity){ $opportunity->load(['customer','lead','owner','product','activities.user']); return view('opportunities.show',compact('opportunity')); }
    public function edit(Opportunity $opportunity){ return view('opportunities.edit',array_merge($this->fd(),['opportunity'=>$opportunity])); }
    public function update(Request $r, Opportunity $opportunity){ $old=$opportunity->toArray(); $opportunity->update($this->val($r)); $this->audit('updated',$opportunity,"Updated opportunity: {$opportunity->name}",$old,$opportunity->toArray()); return redirect()->route('opportunities.show',$opportunity)->with('success','Opportunity updated.'); }
    public function destroy(Opportunity $opportunity){ $name=$opportunity->name; $this->audit('deleted',$opportunity,"Deleted opportunity: {$name}"); $opportunity->delete(); return redirect()->route('opportunities.index')->with('success','Opportunity deleted.'); }
    private function fd(){ return ['customers'=>Customer::orderBy('name')->get(),'leads'=>Lead::orderBy('first_name')->get(),'users'=>User::active()->orderBy('name')->get(),'products'=>Product::where('is_active',true)->orderBy('name')->get()]; }
    private function val(Request $r){ return $r->validate(['name'=>'required|string|max:191','customer_id'=>'nullable|exists:customers,id','lead_id'=>'nullable|exists:leads,id','owner_id'=>'nullable|exists:users,id','product_id'=>'nullable|exists:products,id','expected_revenue'=>'nullable|numeric|min:0','probability'=>'nullable|integer|min:0|max:100','expected_close_date'=>'nullable|date','stage'=>'required|in:prospecting,qualification,proposal,negotiation,closed_won,closed_lost','status'=>'required|in:open,won,lost','description'=>'nullable|string','next_step'=>'nullable|string|max:255']); }
    private function audit($action,$model,$desc,$old=null,$new=null){ AuditLog::create(['user_id'=>auth()->id(),'action'=>$action,'auditable_type'=>get_class($model),'auditable_id'=>$model->id,'description'=>$desc,'old_values'=>$old,'new_values'=>$new,'ip_address'=>request()->ip(),'user_agent'=>substr((string)request()->userAgent(),0,1000)]); }
}