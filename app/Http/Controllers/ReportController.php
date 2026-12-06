<?php
namespace App\Http\Controllers;
use App\Models\Lead; use App\Models\Deal; use App\Models\Invoice; use App\Models\Customer; use App\Models\Task; use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller {
    public function index(Request $r){
        $from = $r->get('from', now()->startOfMonth()->toDateString());
        $to = $r->get('to', now()->endOfMonth()->toDateString());

        $leadTotal = Lead::whereBetween('created_at', [$from.' 00:00:00',$to.' 23:59:59'])->count();
        $leadConverted = Lead::where('status','converted')->whereBetween('created_at', [$from.' 00:00:00',$to.' 23:59:59'])->count();
        $leadConversionRate = $leadTotal > 0 ? round(($leadConverted/$leadTotal)*100,1) : 0;

        $revenue = (float) Invoice::where('status','paid')->whereBetween('issue_date', [$from,$to])->sum('total');
        $pipelineValue = (float) Deal::where('status','open')->sum('value');
        $wonDeals = Deal::where('status','won')->whereBetween('actual_close_date', [$from,$to])->count();
        $lostDeals = Deal::where('status','lost')->whereBetween('actual_close_date', [$from,$to])->count();

        $salesByOwner = Deal::select('owner_id', DB::raw('SUM(CASE WHEN status="won" THEN value ELSE 0 END) as won_value'), DB::raw('COUNT(*) as total_deals'))
            ->with('owner')->groupBy('owner_id')->get();

        $leadsBySource = Lead::select('lead_source_id', DB::raw('count(*) as total'))->with('source')->groupBy('lead_source_id')->get();
        $tasksByStatus = Task::select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total','status');

        $monthlyRevenue = [];
        $monthLabels = [];
        for($i=5;$i>=0;$i--){ $dt=now()->subMonths($i); $monthLabels[]=$dt->format('M Y'); $monthlyRevenue[]=(float) Invoice::where('status','paid')->whereYear('issue_date',$dt->year)->whereMonth('issue_date',$dt->month)->sum('total'); }

        return view('reports.index', compact('from','to','leadTotal','leadConverted','leadConversionRate','revenue','pipelineValue','wonDeals','lostDeals','salesByOwner','leadsBySource','tasksByStatus','monthLabels','monthlyRevenue'));
    }

    public function export(string $type): StreamedResponse {
        $name = $type.'_report_'.now()->format('Ymd_His').'.csv';
        return response()->streamDownload(function() use($type){
            $out = fopen('php://output','w');
            if($type==='leads'){
                fputcsv($out,['ID','Name','Email','Status','Source','Owner','Value','Created At']);
                Lead::with(['source','assignee'])->chunk(200,function($rows) use($out){ foreach($rows as $r) fputcsv($out,[$r->id,$r->full_name,$r->email,$r->status,$r->source->name ?? '',$r->assignee->name ?? '',$r->estimated_value,$r->created_at]); });
            } elseif($type==='deals'){
                fputcsv($out,['ID','Title','Stage','Status','Value','Owner','Expected Close','Actual Close']);
                Deal::with(['stage','owner'])->chunk(200,function($rows) use($out){ foreach($rows as $r) fputcsv($out,[$r->id,$r->title,$r->stage->name ?? '',$r->status,$r->value,$r->owner->name ?? '',$r->expected_close_date,$r->actual_close_date]); });
            } elseif($type==='revenue'){
                fputcsv($out,['Invoice #','Customer','Issue Date','Due Date','Status','Total','Amount Paid']);
                Invoice::with('customer')->chunk(200,function($rows) use($out){ foreach($rows as $r) fputcsv($out,[$r->invoice_number,$r->customer->name ?? '',$r->issue_date,$r->due_date,$r->status,$r->total,$r->amount_paid]); });
            } elseif($type==='customers'){
                fputcsv($out,['ID','Name','Email','Phone','Category','Status','Owner','Created At']);
                Customer::with('owner')->chunk(200,function($rows) use($out){ foreach($rows as $r) fputcsv($out,[$r->id,$r->name,$r->email,$r->phone,$r->category,$r->status,$r->owner->name ?? '',$r->created_at]); });
            } else {
                fputcsv($out,['ID','Title','Status','Priority','Assigned To','Due Date']);
                Task::with('assignee')->chunk(200,function($rows) use($out){ foreach($rows as $r) fputcsv($out,[$r->id,$r->title,$r->status,$r->priority,$r->assignee->name ?? '',$r->due_date]); });
            }
            fclose($out);
        }, $name, ['Content-Type'=>'text/csv']);
    }
}