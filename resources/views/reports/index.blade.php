@extends('layouts.app')
@section('title','Reports')
@section('page-title','Reports & Analytics')
@section('breadcrumb')<li class="breadcrumb-item active">Reports</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">Reports & Analytics</h5><p class="subtitle">Track sales performance, leads, revenue, and team activity.</p></div>
<div class="d-flex gap-2 flex-wrap">
<a href="{{ route('reports.export','leads') }}" class="btn btn-outline-primary btn-sm">Export Leads</a>
<a href="{{ route('reports.export','deals') }}" class="btn btn-outline-primary btn-sm">Export Deals</a>
<a href="{{ route('reports.export','revenue') }}" class="btn btn-outline-primary btn-sm">Export Revenue</a>
<a href="{{ route('reports.export','customers') }}" class="btn btn-outline-primary btn-sm">Export Customers</a>
</div></div>

<div class="filter-bar mb-4"><form method="GET" class="row g-2 align-items-end"><div class="col-md-4"><label class="form-label mb-1">From</label><input type="date" name="from" class="form-control" value="{{ $from }}"></div><div class="col-md-4"><label class="form-label mb-1">To</label><input type="date" name="to" class="form-control" value="{{ $to }}"></div><div class="col-md-4 d-flex gap-2"><button class="btn btn-primary flex-fill">Apply</button><a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">Reset</a></div></form></div>

<div class="row g-3 mb-4">
<div class="col-md-3"><div class="card stat-card"><div class="stat-icon green"><i class="bi bi-currency-dollar"></i></div><div><div class="stat-label">Revenue (Paid)</div><div class="stat-value">${{ number_format($revenue,2) }}</div><div class="stat-meta">Selected period</div></div></div></div>
<div class="col-md-3"><div class="card stat-card"><div class="stat-icon blue"><i class="bi bi-funnel"></i></div><div><div class="stat-label">Lead Conversion</div><div class="stat-value">{{ $leadConversionRate }}%</div><div class="stat-meta">{{ $leadConverted }} / {{ $leadTotal }} leads converted</div></div></div></div>
<div class="col-md-3"><div class="card stat-card"><div class="stat-icon cyan"><i class="bi bi-briefcase"></i></div><div><div class="stat-label">Pipeline Value</div><div class="stat-value">${{ number_format($pipelineValue,2) }}</div><div class="stat-meta">Open deals</div></div></div></div>
<div class="col-md-3"><div class="card stat-card"><div class="stat-icon orange"><i class="bi bi-trophy"></i></div><div><div class="stat-label">Won / Lost Deals</div><div class="stat-value">{{ $wonDeals }} / {{ $lostDeals }}</div><div class="stat-meta">Selected period</div></div></div></div>
</div>

<div class="row g-4 mb-4">
<div class="col-lg-8"><div class="card h-100"><div class="card-header">Revenue (Last 6 Months)</div><div class="card-body"><canvas id="revenueChart" height="120"></canvas></div></div></div>
<div class="col-lg-4"><div class="card h-100"><div class="card-header">Leads by Source</div><div class="card-body"><canvas id="sourceChart" height="220"></canvas></div></div></div>
</div>

<div class="row g-4">
<div class="col-lg-7"><div class="card h-100"><div class="card-header">Sales by Owner</div><div class="card-body p-0"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Owner</th><th>Total Deals</th><th>Won Value</th></tr></thead><tbody>
@forelse($salesByOwner as $row)<tr><td>{{ $row->owner->name ?? 'Unassigned' }}</td><td>{{ $row->total_deals }}</td><td>${{ number_format($row->won_value,2) }}</td></tr>
@empty<tr><td colspan="3" class="text-center text-muted py-4">No data.</td></tr>@endforelse
</tbody></table></div></div></div></div>
<div class="col-lg-5"><div class="card h-100"><div class="card-header">Tasks by Status</div><div class="card-body p-0"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Status</th><th>Count</th></tr></thead><tbody>
@forelse($tasksByStatus as $status => $count)<tr><td class="text-capitalize">{{ str_replace('_',' ',$status) }}</td><td>{{ $count }}</td></tr>
@empty<tr><td colspan="2" class="text-center text-muted py-4">No tasks.</td></tr>@endforelse
</tbody></table></div></div></div></div>
</div>
@endsection
@push('scripts')
<script>
new Chart(document.getElementById('revenueChart'),{type:'line',data:{labels:@json($monthLabels),datasets:[{label:'Revenue',data:@json($monthlyRevenue),borderColor:'#0d6efd',backgroundColor:'rgba(13,110,253,.08)',fill:true,tension:.35}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}});
new Chart(document.getElementById('sourceChart'),{type:'doughnut',data:{labels:@json($leadsBySource->map(fn($r)=>$r->source->name ?? 'Unknown')->values()),datasets:[{data:@json($leadsBySource->pluck('total')->values()),backgroundColor:['#0d6efd','#198754','#f59e0b','#0dcaf0','#6f42c1','#ef4444','#94a3b8']}]},options:{plugins:{legend:{position:'bottom'}}}});
</script>
@endpush