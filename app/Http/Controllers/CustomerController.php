<?php
namespace App\Http\Controllers;
use App\Models\Customer; use App\Models\Company; use App\Models\User; use App\Models\AuditLog;
use Illuminate\Http\Request;
class CustomerController extends Controller {
    public function __construct(){
        $this->middleware('permission:view customers')->only(['index','show']);
        $this->middleware('permission:create customers')->only(['create','store']);
        $this->middleware('permission:edit customers')->only(['edit','update']);
        $this->middleware('permission:delete customers')->only(['destroy']);
    }
    public function index(Request $request){
        $q = Customer::with(['company','owner'])->withCount(['contacts','invoices'])->latest();
        $u = auth()->user();
        if ($u->hasRole('Sales Representative')) { $q->where('owner_id', $u->id); }
        if($s=$request->search){ $q->where(function($w) use($s){ $w->where('name','like',"%$s%")->orWhere('email','like',"%$s%")->orWhere('phone','like',"%$s%"); }); }
        if($request->filled('status')) $q->where('status',$request->status);
        if($request->filled('category')) $q->where('category',$request->category);
        $customers = $q->paginate(15)->withQueryString();
        $categories = Customer::whereNotNull('category')->distinct()->pluck('category');
        return view('customers.index', compact('customers','categories'));
    }
    public function create(){ return view('customers.create',$this->fd()); }
    public function store(Request $request){ $c=Customer::create($this->val($request)); $this->audit('created',$c,"Created customer: {$c->name}"); return redirect()->route('customers.show',$c)->with('success','Customer created.'); }
    public function show(Customer $customer){ $customer->load(['company','owner','contacts','deals.stage','invoices','quotations','tickets','activities.user','notes.user']); return view('customers.show',compact('customer')); }
    public function edit(Customer $customer){ return view('customers.edit',array_merge($this->fd(),['customer'=>$customer])); }
    public function update(Request $request, Customer $customer){ $old=$customer->toArray(); $customer->update($this->val($request)); $this->audit('updated',$customer,"Updated customer: {$customer->name}",$old,$customer->toArray()); return redirect()->route('customers.show',$customer)->with('success','Customer updated.'); }
    public function destroy(Customer $customer){ $name=$customer->name; $this->audit('deleted',$customer,"Deleted customer: {$name}"); $customer->delete(); return redirect()->route('customers.index')->with('success','Customer deleted.'); }
    private function fd(){ return ['companies'=>Company::orderBy('name')->get(),'users'=>User::active()->orderBy('name')->get()]; }
    private function val(Request $r){ return $r->validate(['name'=>'required|string|max:191','type'=>'required|in:business,individual','email'=>'nullable|email|max:191','phone'=>'nullable|string|max:50','company_id'=>'nullable|exists:companies,id','owner_id'=>'nullable|exists:users,id','category'=>'nullable|string|max:100','industry'=>'nullable|string|max:100','website'=>'nullable|string|max:191','address'=>'nullable|string|max:255','city'=>'nullable|string|max:100','state'=>'nullable|string|max:100','country'=>'nullable|string|max:100','postal_code'=>'nullable|string|max:30','tax_number'=>'nullable|string|max:100','status'=>'required|in:active,inactive,churned','notes'=>'nullable|string']); }
    private function audit($action,$model,$desc,$old=null,$new=null){ AuditLog::create(['user_id'=>auth()->id(),'action'=>$action,'auditable_type'=>get_class($model),'auditable_id'=>$model->id,'description'=>$desc,'old_values'=>$old,'new_values'=>$new,'ip_address'=>request()->ip(),'user_agent'=>substr((string)request()->userAgent(),0,1000)]); }
}