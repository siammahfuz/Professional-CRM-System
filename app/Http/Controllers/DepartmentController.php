<?php
namespace App\Http\Controllers;
use App\Models\Department; use Illuminate\Http\Request;
class DepartmentController extends Controller {
    public function index(){ $departments = Department::withCount('users')->latest()->get(); return view('departments.index', compact('departments')); }
    public function create(){ return view('departments.create'); }
    public function store(Request $r){ $data=$r->validate(['name'=>'required|string|max:191','description'=>'nullable|string','is_active'=>'nullable|boolean']); $data['is_active']=$r->boolean('is_active',true); Department::create($data); return redirect()->route('departments.index')->with('success','Department created.'); }
    public function edit(Department $department){ return view('departments.edit', compact('department')); }
    public function update(Request $r, Department $department){ $data=$r->validate(['name'=>'required|string|max:191','description'=>'nullable|string','is_active'=>'nullable|boolean']); $data['is_active']=$r->boolean('is_active'); $department->update($data); return redirect()->route('departments.index')->with('success','Department updated.'); }
    public function destroy(Department $department){ $department->delete(); return redirect()->route('departments.index')->with('success','Department deleted.'); }
}