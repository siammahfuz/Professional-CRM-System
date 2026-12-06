<?php
namespace App\Http\Controllers;
use App\Models\EmailTemplate; use App\Models\EmailLog; use App\Models\AuditLog; use Illuminate\Http\Request;
class EmailTemplateController extends Controller {
    public function index(){ $templates = EmailTemplate::latest()->paginate(15); return view('email_templates.index', compact('templates')); }
    public function create(){ return view('email_templates.create'); }
    public function store(Request $r){ $data=$this->val($r); $data['created_by']=auth()->id(); $data['is_active']=$r->boolean('is_active',true); $t=EmailTemplate::create($data); $this->audit('created',$t,"Created email template: {$t->name}"); return redirect()->route('email-templates.index')->with('success','Template created.'); }
    public function show(EmailTemplate $email_template){ $email_template->load(['creator','logs'=>fn($q)=>$q->latest()->limit(20)]); return view('email_templates.show',['template'=>$email_template]); }
    public function edit(EmailTemplate $email_template){ return view('email_templates.edit',['template'=>$email_template]); }
    public function update(Request $r, EmailTemplate $email_template){ $data=$this->val($r); $data['is_active']=$r->boolean('is_active'); $email_template->update($data); $this->audit('updated',$email_template,"Updated email template: {$email_template->name}"); return redirect()->route('email-templates.index')->with('success','Template updated.'); }
    public function destroy(EmailTemplate $email_template){ $name=$email_template->name; $this->audit('deleted',$email_template,"Deleted email template: {$name}"); $email_template->delete(); return redirect()->route('email-templates.index')->with('success','Template deleted.'); }
    public function logSend(Request $r, EmailTemplate $email_template){
        $data=$r->validate(['to_email'=>'required|email','to_name'=>'nullable|string|max:191','subject'=>'required|string|max:191','body'=>'nullable|string']);
        EmailLog::create(['email_template_id'=>$email_template->id,'to_email'=>$data['to_email'],'to_name'=>$data['to_name'] ?? null,'subject'=>$data['subject'],'body'=>$data['body'] ?? $email_template->body,'user_id'=>auth()->id(),'status'=>'logged']);
        return back()->with('success','Email activity logged. (Actual sending requires SMTP configuration in .env; this entry was recorded in Email Logs.)');
    }
    private function val(Request $r){ return $r->validate(['name'=>'required|string|max:191','subject'=>'required|string|max:191','body'=>'required|string','category'=>'nullable|string|max:100','is_active'=>'nullable|boolean']); }
    private function audit($action,$model,$desc,$old=null,$new=null){ AuditLog::create(['user_id'=>auth()->id(),'action'=>$action,'auditable_type'=>get_class($model),'auditable_id'=>$model->id,'description'=>$desc,'old_values'=>$old,'new_values'=>$new,'ip_address'=>request()->ip(),'user_agent'=>substr((string)request()->userAgent(),0,1000)]); }
}