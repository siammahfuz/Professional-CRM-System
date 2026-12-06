<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Customer;
use App\Models\Contact;
use App\Models\Opportunity;
use App\Models\Deal;
use App\Models\Task;
use App\Models\Activity;
use App\Models\Invoice;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isSalesRep = $user->hasRole('Sales Representative');

        $leadQuery = Lead::query();
        $dealQuery = Deal::query();
        $taskQuery = Task::query();
        $activityQuery = Activity::query();
        if ($isSalesRep) {
            $leadQuery->where('assigned_to', $user->id);
            $dealQuery->where('owner_id', $user->id);
            $taskQuery->where('assigned_to', $user->id);
            $activityQuery->where('assigned_to', $user->id);
        }

        $stats = [
            'leads' => (clone $leadQuery)->count(),
            'customers' => Customer::count(),
            'contacts' => Contact::count(),
            'opportunities' => Opportunity::when($isSalesRep, fn($q)=>$q->where('owner_id',$user->id))->count(),
            'active_deals' => (clone $dealQuery)->where('status','open')->count(),
            'won_deals' => (clone $dealQuery)->where('status','won')->count(),
            'lost_deals' => (clone $dealQuery)->where('status','lost')->count(),
            'revenue' => (float) Invoice::where('status','paid')->sum('total'),
            'open_tasks' => (clone $taskQuery)->whereIn('status',['pending','in_progress'])->count(),
            'upcoming_activities' => (clone $activityQuery)->where('status','planned')->where('scheduled_at','>=',now())->count(),
            'open_tickets' => Ticket::whereIn('status',['open','in_progress','waiting'])->count(),
            'pipeline_value' => (float) (clone $dealQuery)->where('status','open')->sum('value'),
        ];

        $leadsByStatus = (clone $leadQuery)->select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total','status');
        $leadStatusLabels = ['new','contacted','qualified','unqualified','converted','lost'];
        $leadStatusData = array_map(fn($s) => (int) ($leadsByStatus[$s] ?? 0), $leadStatusLabels);

        $monthlyRevenue = [];
        $monthLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $dt = now()->subMonths($i);
            $monthLabels[] = $dt->format('M Y');
            $monthlyRevenue[] = (float) Invoice::where('status','paid')
                ->whereYear('issue_date', $dt->year)
                ->whereMonth('issue_date', $dt->month)
                ->sum('total');
        }

        $pipeline = DB::table('pipeline_stages')
            ->leftJoin('deals', function($join) use ($isSalesRep, $user) {
                $join->on('deals.pipeline_stage_id','=','pipeline_stages.id')->whereNull('deals.deleted_at');
                if ($isSalesRep) $join->where('deals.owner_id', $user->id);
            })
            ->select('pipeline_stages.name', 'pipeline_stages.color', DB::raw('COUNT(deals.id) as deal_count'), DB::raw('COALESCE(SUM(deals.value),0) as total_value'))
            ->groupBy('pipeline_stages.id','pipeline_stages.name','pipeline_stages.color','pipeline_stages.position')
            ->orderBy('pipeline_stages.position')
            ->get();

        $recentLeads = (clone $leadQuery)->with(['source','assignee'])->latest()->limit(6)->get();
        $upcomingTasks = (clone $taskQuery)->with('assignee')->whereIn('status',['pending','in_progress'])->orderBy('due_date')->limit(6)->get();
        $recentActivities = (clone $activityQuery)->with(['user','related'])->latest()->limit(6)->get();

        $conversionRate = $stats['leads'] > 0 ? round(((clone $leadQuery)->where('status','converted')->count() / max($stats['leads'],1)) * 100, 1) : 0;

        return view('dashboard.index', compact(
            'stats','leadStatusLabels','leadStatusData','monthLabels','monthlyRevenue','pipeline',
            'recentLeads','upcomingTasks','recentActivities','conversionRate'
        ));
    }
}