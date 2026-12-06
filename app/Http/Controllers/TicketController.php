<?php
namespace App\Http\Controllers;
use App\Models\Ticket; use App\Models\TicketComment; use App\Models\Customer; use App\Models\Contact; use App\Models\User; use App\Models\AuditLog;
use App\Notifications\SimpleNotification;
use Illuminate\Http\Request;
class TicketController extends Controller {
    public function __construct(){
        $this->middleware('permission:view tickets')->only(['index','show']);
        $this->middleware('permission:create tickets')->only(['create','store']);
        $this->middleware('permission:edit tickets')->only(['edit','update']);
        $this->middleware('permission:delete tickets')->only(['destroy']);
    }
    public function index(Request $r){ $q=Ticket::with(['customer','assignee'])->latest(); if($s=$r->search) $q->where(function($w) use($s){$w->where('subject','like',"%$s%")->orWhere('ticket_number','like',"%$s%");}); if($r->filled('status')) $q->where('status',$r->status); if($r->filled('priority')) $q->where('priority',$r->priority); $tickets=$q->paginate(15)->withQueryString(); return view('tickets.index',compact('tickets')); }
    public function create(){ return view('tickets.create',$this->fd()); }
    public function store(Request $r){ $data=$this->val($r); $data['ticket_number']=Ticket::nextNumber(); $data['created_by']=auth()->id(); $t=Ticket::create($data); $this->audit('created',$t,"Created ticket: {$t->ticket_number}"); $this->notifyAssignee($t,'New ticket assigned',"Ticket {$t->ticket_number} was assigned to you."); return redirect()->route('tickets.show',$t)->with('success','Ticket created.'); }
    public function show(Ticket $ticket){ $ticket->load(['customer','contact','assignee','creator','comments.user']); return view('tickets.show',compact('ticket')); }
    public function edit(Ticket $ticket){ return view('tickets.edit',array_merge($this->fd(),['ticket'=>$ticket])); }
    public function update(Request $r, Ticket $ticket){ $old=$ticket->toArray(); $data=$this->val($r); if($data['status']==='resolved' && !$ticket->resolved_at) $data['resolved_at']=now(); if($data['status']==='closed' && !$ticket->closed_at) $data['closed_at']=now(); $ticket->update($data); $this->audit('updated',$ticket,"Updated ticket: {$ticket->ticket_number}",$old,$ticket->toArray()); if(($old['assigned_to'] ?? null) != $ticket->assigned_to) $this->notifyAssignee($ticket,'Ticket assigned to you',"Ticket {$ticket->ticket_number} was assigned to you."); return redirect()->route('tickets.show',$ticket)->with('success','Ticket updated.'); }
    public function destroy(Ticket $ticket){ $n=$ticket->ticket_number; $this->audit('deleted',$ticket,"Deleted ticket: {$n}"); $ticket->delete(); return redirect()->route('tickets.index')->with('success','Ticket deleted.'); }
    public function comment(Request $r, Ticket $ticket){ $data=$r->validate(['body'=>'required|string','is_internal'=>'nullable|boolean']); $data['user_id']=auth()->id(); $data['is_internal']=$r->boolean('is_internal'); $ticket->comments()->create($data); if($ticket->assigned_to && $ticket->assigned_to != auth()->id()){ $u=User::find($ticket->assigned_to); if($u) $u->notify(new SimpleNotification(['title'=>'Ticket comment','message'=>"New comment on {$ticket->ticket_number}",'type'=>'ticket','url'=>route('tickets.show',$ticket)])); } return back()->with('success','Comment added.'); }
    private function fd(){ return ['customers'=>Customer::orderBy('name')->get(),'contacts'=>Contact::orderBy('first_name')->get(),'users'=>User::active()->orderBy('name')->get()]; }
    private function val(Request $r){ return $r->validate(['subject'=>'required|string|max:191','description'=>'required|string','customer_id'=>'nullable|exists:customers,id','contact_id'=>'nullable|exists:contacts,id','assigned_to'=>'nullable|exists:users,id','department'=>'nullable|string|max:100','priority'=>'required|in:low,medium,high,urgent','status'=>'required|in:open,in_progress,waiting,resolved,closed','due_at'=>'nullable|date']); }
    private function audit($action,$model,$desc,$old=null,$new=null){ AuditLog::create(['user_id'=>auth()->id(),'action'=>$action,'auditable_type'=>get_class($model),'auditable_id'=>$model->id,'description'=>$desc,'old_values'=>$old,'new_values'=>$new,'ip_address'=>request()->ip(),'user_agent'=>substr((string)request()->userAgent(),0,1000)]); }
    private function notifyAssignee(Ticket $t,string $title,string $message): void { if(!$t->assigned_to || $t->assigned_to==auth()->id()) return; $u=User::find($t->assigned_to); if($u) $u->notify(new SimpleNotification(['title'=>$title,'message'=>$message,'type'=>'ticket','url'=>route('tickets.show',$t)])); }
}