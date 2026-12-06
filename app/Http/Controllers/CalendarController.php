<?php
namespace App\Http\Controllers;
use App\Models\Task; use App\Models\Activity;
use Illuminate\Http\Request;
class CalendarController extends Controller {
    public function index(){ return view('calendar.index'); }
    public function events(Request $r){
        $start = $r->get('start', now()->startOfMonth()->toDateString());
        $end = $r->get('end', now()->endOfMonth()->toDateString());
        $events = [];
        $tasks = Task::whereNotNull('due_date')->whereBetween('due_date', [$start, $end])->get();
        foreach($tasks as $t){
            $events[] = ['id'=>'task-'.$t->id,'title'=>'Task: '.$t->title,'start'=>$t->due_date->format('Y-m-d'),'url'=>route('tasks.show',$t),'backgroundColor'=>'#0d6efd','borderColor'=>'#0d6efd'];
        }
        $activities = Activity::whereNotNull('scheduled_at')->whereBetween('scheduled_at', [$start.' 00:00:00', $end.' 23:59:59'])->get();
        foreach($activities as $a){
            $events[] = ['id'=>'act-'.$a->id,'title'=>ucfirst($a->type).': '.$a->subject,'start'=>$a->scheduled_at->format('Y-m-d\TH:i:s'),'url'=>route('activities.show',$a),'backgroundColor'=>'#198754','borderColor'=>'#198754'];
        }
        return response()->json($events);
    }
}