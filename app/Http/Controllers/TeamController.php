<?php
namespace App\Http\Controllers;
use App\Models\Team; use App\Models\Department; use App\Models\User; use Illuminate\Http\Request;
class TeamController extends Controller {
    public function index(){ $teams = Team::with(['department','manager'])->withCount('members')->latest()->get(); return view('teams.index', compact('teams')); }
    public function create(){ return view('teams.create',['departments'=>Department::orderBy('name')->get(),'users'=>User::active()->orderBy('name')->get()]); }
    public function store(Request $r){ $data=$r->validate(['name'=>'required|string|max:191','description'=>'nullable|string','department_id'=>'nullable|exists:departments,id','manager_id'=>'nullable|exists:users,id','is_active'=>'nullable|boolean']); $data['is_active']=$r->boolean('is_active',true); Team::create($data); return redirect()->route('teams.index')->with('success','Team created.'); }
    public function edit(Team $team){ return view('teams.edit',['team'=>$team,'departments'=>Department::orderBy('name')->get(),'users'=>User::active()->orderBy('name')->get()]); }
    public function update(Request $r, Team $team){ $data=$r->validate(['name'=>'required|string|max:191','description'=>'nullable|string','department_id'=>'nullable|exists:departments,id','manager_id'=>'nullable|exists:users,id','is_active'=>'nullable|boolean']); $data['is_active']=$r->boolean('is_active'); $team->update($data); return redirect()->route('teams.index')->with('success','Team updated.'); }
    public function destroy(Team $team){ $team->delete(); return redirect()->route('teams.index')->with('success','Team deleted.'); }
}