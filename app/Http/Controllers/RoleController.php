<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; use Spatie\Permission\Models\Role; use Spatie\Permission\Models\Permission; use App\Models\AuditLog;
class RoleController extends Controller {
    public function index(){ $roles = Role::withCount('users')->with('permissions')->orderBy('name')->get(); return view('roles.index', compact('roles')); }
    public function create(){ $permissions = Permission::orderBy('name')->get(); return view('roles.create', compact('permissions')); }
    public function store(Request $r){ $data=$r->validate(['name'=>'required|string|max:100|unique:roles,name','permissions'=>'nullable|array']); $role=Role::create(['name'=>$data['name'],'guard_name'=>'web']); $role->syncPermissions($data['permissions'] ?? []); AuditLog::create(['user_id'=>auth()->id(),'action'=>'created','description'=>"Created role: {$role->name}",'ip_address'=>$r->ip(),'user_agent'=>substr((string)$r->userAgent(),0,1000)]); return redirect()->route('roles.index')->with('success','Role created.'); }
    public function edit(Role $role){ $permissions = Permission::orderBy('name')->get(); $role->load('permissions'); return view('roles.edit', compact('role','permissions')); }
    public function update(Request $r, Role $role){ if($role->name==='Super Admin') return back()->with('error','Super Admin role cannot be modified.'); $data=$r->validate(['name'=>'required|string|max:100|unique:roles,name,'.$role->id,'permissions'=>'nullable|array']); $role->update(['name'=>$data['name']]); $role->syncPermissions($data['permissions'] ?? []); return redirect()->route('roles.index')->with('success','Role updated.'); }
    public function destroy(Role $role){ if(in_array($role->name,['Super Admin','Admin'])) return back()->with('error','Core roles cannot be deleted.'); if($role->users()->count()>0) return back()->with('error','Cannot delete a role assigned to users.'); $role->delete(); return redirect()->route('roles.index')->with('success','Role deleted.'); }
}