<?php
namespace App\Http\Controllers;
use App\Models\PipelineStage;
use Illuminate\Http\Request;
class PipelineStageController extends Controller {
    public function index(){ $stages = PipelineStage::orderBy('position')->get(); return view('pipeline_stages.index', compact('stages')); }
    public function create(){ return view('pipeline_stages.create'); }
    public function store(Request $r){ $data=$this->val($r); $data['is_won']=$r->boolean('is_won'); $data['is_lost']=$r->boolean('is_lost'); $data['is_active']=$r->boolean('is_active',true); PipelineStage::create($data); return redirect()->route('pipeline-stages.index')->with('success','Stage created.'); }
    public function edit(PipelineStage $pipeline_stage){ return view('pipeline_stages.edit',['stage'=>$pipeline_stage]); }
    public function update(Request $r, PipelineStage $pipeline_stage){ $data=$this->val($r); $data['is_won']=$r->boolean('is_won'); $data['is_lost']=$r->boolean('is_lost'); $data['is_active']=$r->boolean('is_active'); $pipeline_stage->update($data); return redirect()->route('pipeline-stages.index')->with('success','Stage updated.'); }
    public function destroy(PipelineStage $pipeline_stage){ if($pipeline_stage->deals()->count()>0) return back()->with('error','Cannot delete a stage that has deals. Move deals first.'); $pipeline_stage->delete(); return redirect()->route('pipeline-stages.index')->with('success','Stage deleted.'); }
    private function val(Request $r){ return $r->validate(['name'=>'required|string|max:100','position'=>'required|integer|min:0','color'=>'nullable|string|max:20','probability'=>'required|integer|min:0|max:100','is_won'=>'nullable|boolean','is_lost'=>'nullable|boolean','is_active'=>'nullable|boolean']); }
}