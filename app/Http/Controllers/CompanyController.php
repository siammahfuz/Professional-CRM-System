<?php
namespace App\Http\Controllers;
use App\Models\Company; use App\Models\User; use App\Models\AuditLog;
use Illuminate\Http\Request;
class CompanyController extends Controller {
    public function __construct(){
        $this->middleware('permission:view companies')->only(['index','show']);
        $this->middleware('permission:create companies')->only(['create','store']);
        $this->middleware('permission:edit companies')->only(['edit','update']);
        $this->middleware('permission:delete companies')->only(['destroy']);
    }
    public function index(Request $request){
        $q = Company::with('owner')->withCount(['contacts','customers','deals'])->latest();
        if($s=$request->search){ $q->where(function($w) use($s){ $w->where('name','like',"%$s%")->orWhere('email','like',"%$s%")->orWhere('industry','like',"%$s%"); }); }
        $companies = $q->paginate(15)->withQueryString();
        return view('companies.index', compact('companies'));
    }
    public function create(){ return view('companies.create',['users'=>User::active()->orderBy('name')->get()]); }
    public function store(Request $r){ $c=Company::create($this->val($r)); $this->audit('created',$c,"Created company: {$c->name}"); return redirect()->route('companies.show',$c)->with('success','Company created.'); }
    public function show(Company $company){ $company->load(['owner','contacts','customers','deals.stage','leads']); return view('companies.show',compact('company')); }
    public function edit(Company $company){ return view('companies.edit',['company'=>$company,'users'=>User::active()->orderBy('name')->get()]); }
    public function update(Request $r, Company $company){ $old=$company->toArray(); $company->update($this->val($r)); $this->audit('updated',$company,"Updated company: {$company->name}",$old,$company->toArray()); return redirect()->route('companies.show',$company)->with('success','Company updated.'); }
    public function destroy(Company $company){ $name=$company->name; $this->audit('deleted',$company,"Deleted company: {$name}"); $company->delete(); return redirect()->route('companies.index')->with('success','Company deleted.'); }
    private function val(Request $r){ return $r->validate(['name'=>'required|string|max:191','industry'=>'nullable|string|max:100','website'=>'nullable|string|max:191','phone'=>'nullable|string|max:50','email'=>'nullable|email|max:191','address'=>'nullable|string|max:255','city'=>'nullable|string|max:100','state'=>'nullable|string|max:100','country'=>'nullable|string|max:100','postal_code'=>'nullable|string|max:30','notes'=>'nullable|string','owner_id'=>'nullable|exists:users,id']); }
    private function audit($action,$model,$desc,$old=null,$new=null){ AuditLog::create(['user_id'=>auth()->id(),'action'=>$action,'auditable_type'=>get_class($model),'auditable_id'=>$model->id,'description'=>$desc,'old_values'=>$old,'new_values'=>$new,'ip_address'=>request()->ip(),'user_agent'=>substr((string)request()->userAgent(),0,1000)]); }
}