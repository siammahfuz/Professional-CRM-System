@extends('layouts.app')
@section('title','Dashboard')
@section('page-title','Dashboard')
@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon blue"><i class="bi bi-funnel"></i></div>
            <div><div class="stat-label">Total Leads</div><div class="stat-value">{{ number_format($stats['leads']) }}</div><div class="stat-meta">Conversion rate: {{ $conversionRate }}%</div></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon green"><i class="bi bi-people"></i></div>
            <div><div class="stat-label">Customers</div><div class="stat-value">{{ number_format($stats['customers']) }}</div><div class="stat-meta">{{ number_format($stats['contacts']) }} contacts</div></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon orange"><i class="bi bi-briefcase"></i></div>
            <div><div class="stat-label">Active Deals</div><div class="stat-value">{{ number_format($stats['active_deals']) }}</div><div class="stat-meta">Pipeline: ${{ number_format($stats['pipeline_value'], 2) }}</div></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon cyan"><i class="bi bi-currency-dollar"></i></div>
            <div><div class="stat-label">Revenue (Paid)</div><div class="stat-value">${{ number_format($stats['revenue'], 2) }}</div><div class="stat-meta">Won: {{ $stats['won_deals'] }} / Lost: {{ $stats['lost_deals'] }}</div></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon purple"><i class="bi bi-bullseye"></i></div>
            <div><div class="stat-label">Opportunities</div><div class="stat-value">{{ number_format($stats['opportunities']) }}</div><div class="stat-meta">Open opportunities</div></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon blue"><i class="bi bi-check2-square"></i></div>
            <div><div class="stat-label">Open Tasks</div><div class="stat-value">{{ number_format($stats['open_tasks']) }}</div><div class="stat-meta">Pending / in progress</div></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon green"><i class="bi bi-calendar-event"></i></div>
            <div><div class="stat-label">Upcoming Activities</div><div class="stat-value">{{ number_format($stats['upcoming_activities']) }}</div><div class="stat-meta">Scheduled ahead</div></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon red"><i class="bi bi-life-preserver"></i></div>
            <div><div class="stat-label">Open Tickets</div><div class="stat-value">{{ number_format($stats['open_tickets']) }}</div><div class="stat-meta">Needs attention</div></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-graph-up me-2 text-primary"></i>Revenue Overview</span>
                <span class="text-muted small">Last 6 months (paid invoices)</span>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="110"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart me-2 text-primary"></i>Leads by Status</div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="leadChart" height="220"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-kanban me-2 text-primary"></i>Pipeline Summary</span>
                <a href="{{ route('deals.pipeline') }}" class="btn btn-sm btn-outline-primary">Open Pipeline</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>Stage</th><th>Deals</th><th>Value</th></tr></thead>
                        <tbody>
                        @forelse($pipeline as $stage)
                            <tr>
                                <td><span class="d-inline-block rounded-circle me-2" style="width:10px;height:10px;background:{{ $stage->color }}"></span>{{ $stage->name }}</td>
                                <td>{{ $stage->deal_count }}</td>
                                <td>${{ number_format($stage->total_value, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">No pipeline stages yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-check2-square me-2 text-primary"></i>Upcoming Tasks</span>
                <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>Task</th><th>Assigned To</th><th>Due</th><th>Status</th></tr></thead>
                        <tbody>
                        @forelse($upcomingTasks as $task)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $task->title }}</div>
                                    <div class="small text-muted text-capitalize"><i class="bi bi-flag-fill priority-{{ $task->priority }}"></i> {{ $task->priority }}</div>
                                </td>
                                <td>{{ $task->assignee->name ?? 'Unassigned' }}</td>
                                <td>{{ $task->due_date?->format('M d, Y') ?? '—' }}</td>
                                <td><span class="badge badge-status badge-{{ $task->status }}">{{ str_replace('_',' ',$task->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No upcoming tasks.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-funnel me-2 text-primary"></i>Recent Leads</span>
                <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>Name</th><th>Company</th><th>Source</th><th>Status</th><th>Owner</th></tr></thead>
                        <tbody>
                        @forelse($recentLeads as $lead)
                            <tr>
                                <td>
                                    <a href="{{ route('leads.show', $lead) }}" class="text-decoration-none fw-semibold">{{ $lead->full_name }}</a>
                                    <div class="small text-muted">{{ $lead->email ?? 'No email' }}</div>
                                </td>
                                <td>{{ $lead->company_name ?? '—' }}</td>
                                <td>{{ $lead->source->name ?? '—' }}</td>
                                <td><span class="badge badge-status badge-{{ $lead->status }}">{{ $lead->status }}</span></td>
                                <td>{{ $lead->assignee->name ?? 'Unassigned' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No leads yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-activity me-2 text-primary"></i>Recent Activities</span>
                <a href="{{ route('activities.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                <div class="timeline">
                    @forelse($recentActivities as $activity)
                        <div class="timeline-item">
                            <div class="d-flex justify-content-between gap-2">
                                <div>
                                    <div class="fw-semibold">{{ $activity->subject }}</div>
                                    <div class="small text-muted text-capitalize">{{ $activity->type }} • {{ $activity->user->name ?? 'System' }}</div>
                                </div>
                                <div class="small text-muted text-nowrap">{{ $activity->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-muted">No activities yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const revenueCtx = document.getElementById('revenueChart');
new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: @json($monthLabels),
        datasets: [{
            label: 'Revenue',
            data: @json($monthlyRevenue),
            borderColor: '#0d6efd',
            backgroundColor: 'rgba(13,110,253,0.08)',
            fill: true,
            tension: 0.4,
            pointRadius: 4,
            pointBackgroundColor: '#0d6efd'
        }]
    },
    options: {responsive:true, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true, ticks:{callback:v=>'$'+v}}}}
});

new Chart(document.getElementById('leadChart'), {
    type: 'doughnut',
    data: {
        labels: @json(array_map('ucfirst', $leadStatusLabels)),
        datasets: [{
            data: @json($leadStatusData),
            backgroundColor: ['#0d6efd','#f59e0b','#198754','#6c757d','#20c997','#dc3545'],
            borderWidth: 0
        }]
    },
    options: {responsive:true, plugins:{legend:{position:'bottom'}}}
});
</script>
@endpush