<?php
namespace App\Http\Controllers;
use App\Models\Task; use App\Models\User; use App\Models\Lead; use App\Models\Deal; use App\Models\Customer; use App\Models\Ticket; use App\Models\AuditLog;
use App\Notifications\SimpleNotification;
use Illuminate\Http\Request;
class TaskController extends Controller {
    public function __construct(){
        $this->middleware('permission:view tasks')->only(['index','show']);
        $this->middleware('permission:create tasks')->only(['create','store']);
        $this->middleware('permission:edit tasks')->only(['edit','update']);
        $this->middleware('permission:delete tasks')->only(['destroy']);
    }
    public function index(Request $r){
        $q = Task::with(['assignee','creator','related'])->latest();
        $u = auth()->user();
        if ($u->hasRole('Sales Representative')) {
            $q->where(function($w) use($u){ $w->where('assigned_to',$u->id)->orWhere('created_by',$u->id); });
        }
        if($s=$r->search) $q->where('title','like',"%$s%");
        if($r->filled('status')) $q->where('status',$r->status);
        if($r->filled('priority')) $q->where('priority',$r->priority);
        if($r->filled('assigned_to')) $q->where('assigned_to',$r->assigned_to);
        if($r->filled('due')) { if($r->due==='overdue') $q->overdue(); if($r->due==='today') $q->whereDate('due_date',today()); }
        $tasks = $q->paginate(15)->withQueryString();
        $users = User::active()->orderBy('name')->get();
        return view('tasks.index', compact('tasks','users'));
    }
    public function create(Request $r){ return view('tasks.create',$this->fd($r)); }
    public function store(Request $r){
        $data=$this->val($r); $data['created_by']=auth()->id();
        $task = Task::create($data); $this->audit('created',$task,"Created task: {$task->title}");
        $this->notifyAssignee($task, 'New task assigned', "You were assigned task: {$task->title}");
        return redirect()->route('tasks.index')->with('success','Task created.');
    }
    public function show(Task $task){ $task->load(['assignee','creator','related']); return view('tasks.show',compact('task')); }
    public function edit(Task $task){ return view('tasks.edit',array_merge($this->fd(request()),['task'=>$task])); }
    public function update(Request $r, Task $task){
        $old=$task->toArray(); $data=$this->val($r);
        if($data['status']==='completed' && !$task->completed_at) $data['completed_at']=now();
        if($data['status']!=='completed') $data['completed_at']=null;
        $task->update($data); $this->audit('updated',$task,"Updated task: {$task->title}",$old,$task->toArray());
        if(($old['assigned_to'] ?? null) != $task->assigned_to) $this->notifyAssignee($task, 'Task assigned to you', "You were assigned task: {$task->title}");
        return redirect()->route('tasks.index')->with('success','Task updated.');
    }
    public function destroy(Task $task){ $name=$task->title; $this->audit('deleted',$task,"Deleted task: {$name}"); $task->delete(); return redirect()->route('tasks.index')->with('success','Task deleted.'); }
    public function updateStatus(Request $r, Task $task){ $r->validate(['status'=>'required|in:pending,in_progress,completed,cancelled']); $task->update(['status'=>$r->status,'completed_at'=>$r->status==='completed'?now():null]); if($r->expectsJson()) return response()->json(['ok'=>true]); return back()->with('success','Task status updated.'); }
    private function fd(Request $r){
        $relatedType = $r->get('related_type', old('related_type'));
        $relatedId = $r->get('related_id', old('related_id'));
        return ['users'=>User::active()->orderBy('name')->get(),'relatedType'=>$relatedType,'relatedId'=>$relatedId,
            'leads'=>Lead::orderBy('first_name')->get(),'deals'=>Deal::orderBy('title')->get(),'customers'=>Customer::orderBy('name')->get(),'tickets'=>Ticket::orderByDesc('id')->limit(100)->get()];
    }
    private function val(Request $r){ return $r->validate(['title'=>'required|string|max:191','description'=>'nullable|string','assigned_to'=>'nullable|exists:users,id','related_type'=>'nullable|string|max:191','related_id'=>'nullable|integer','priority'=>'required|in:low,medium,high,urgent','status'=>'required|in:pending,in_progress,completed,cancelled','due_date'=>'nullable|date','due_time'=>'nullable','reminder_at'=>'nullable|date']); }
    private function audit($action,$model,$desc,$old=null,$new=null){ AuditLog::create(['user_id'=>auth()->id(),'action'=>$action,'auditable_type'=>get_class($model),'auditable_id'=>$model->id,'description'=>$desc,'old_values'=>$old,'new_values'=>$new,'ip_address'=>request()->ip(),'user_agent'=>substr((string)request()->userAgent(),0,1000)]); }
    private function notifyAssignee(Task $task, string $title, string $message): void {
        if(!$task->assigned_to || $task->assigned_to == auth()->id()) return;
        $user = User::find($task->assigned_to);
        if($user) $user->notify(new SimpleNotification(['title'=>$title,'message'=>$message,'type'=>'task','task_id'=>$task->id,'url'=>route('tasks.show',$task)]));
    }
}