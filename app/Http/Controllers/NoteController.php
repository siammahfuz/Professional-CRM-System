<?php
namespace App\Http\Controllers;
use App\Models\Note; use Illuminate\Http\Request;
class NoteController extends Controller {
    public function store(Request $r){ $data=$r->validate(['noteable_type'=>'required|string','noteable_id'=>'required|integer','body'=>'required|string']); $data['user_id']=auth()->id(); Note::create($data); return back()->with('success','Note added.'); }
    public function destroy(Note $note){ $note->delete(); return back()->with('success','Note deleted.'); }
}