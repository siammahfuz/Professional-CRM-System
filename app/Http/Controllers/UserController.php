<?php
namespace App\Http\Controllers;
use App\Models\User; use App\Models\Department; use App\Models\Team; use App\Models\AuditLog;
use Illuminate\Http\Request; use Illuminate\Support\Facades\Hash; use Spatie\Permission\Models\Role;
class UserController extends Controller {
    public function index(){ $users = User::with(['roles','department','team'])->latest()->paginate(15); return view('users.index', compact('users')); }
    public function create(){ return view('users.create',$this->fd()); }
    public function store(Request $r){
        $data=$r->validate(['name'=>'required|string|max:191','email'=>'required|email|max:191|unique:users,email','password'=>'required|min:8|confirmed','phone'=>'nullable|string|max:50','job_title'=>'nullable|string|max:100','department_id'=>'nullable|exists:departments,id','team_id'=>'nullable|exists:teams,id','role'=>'required|string','is_active'=>'nullable|boolean']);
        $data['password']=Hash::make($data['password']); $data['is_active']=$r->boolean('is_active',true); $data['must_change_password']=true;
        $role=$data['role']; unset($data['role']);
        $user=User::create($data); $user->syncRoles([$role]);
        AuditLog::create(['user_id'=>auth()->id(),'action'=>'created','auditable_type'=>User::class,'auditable_id'=>$user->id,'description'=>"Created user: {$user->name}",'ip_address'=>$r->ip(),'user_agent'=>substr((string)$r->userAgent(),0,1000)]);
        return redirect()->route('users.index')->with('success','User created.');
    }
    public function edit(User $user){ return view('users.edit',array_merge($this->fd(),['user'=>$user])); }
    public function update(Request $r, User $user){
        $data=$r->validate(['name'=>'required|string|max:191','email'=>'required|email|max:191|unique:users,email,'.$user->id,'password'=>'nullable|min:8|confirmed','phone'=>'nullable|string|max:50','job_title'=>'nullable|string|max:100','department_id'=>'nullable|exists:departments,id','team_id'=>'nullable|exists:teams,id','role'=>'required|string','is_active'=>'nullable|boolean']);
        $role=$data['role']; unset($data['role']);
        if(!empty($data['password'])){ $data['password']=Hash::make($data['password']); $data['must_change_password']=true; } else { unset($data['password']); }
        $data['is_active']=$r->boolean('is_active');
        $user->update($data); $user->syncRoles([$role]);
        AuditLog::create(['user_id'=>auth()->id(),'action'=>'updated','auditable_type'=>User::class,'auditable_id'=>$user->id,'description'=>"Updated user: {$user->name}",'ip_address'=>$r->ip(),'user_agent'=>substr((string)$r->userAgent(),0,1000)]);
        return redirect()->route('users.index')->with('success','User updated.');
    }
    public function destroy(User $user){ if($user->id===auth()->id()) return back()->with('error','You cannot delete your own account.'); $name=$user->name; $user->delete(); AuditLog::create(['user_id'=>auth()->id(),'action'=>'deleted','description'=>"Deleted user: {$name}",'ip_address'=>request()->ip(),'user_agent'=>substr((string)request()->userAgent(),0,1000)]); return redirect()->route('users.index')->with('success','User deleted.'); }
    private function fd(){ return ['roles'=>Role::orderBy('name')->get(),'departments'=>Department::orderBy('name')->get(),'teams'=>Team::orderBy('name')->get()]; }
}