@extends('layouts.app')
@section('title', $lead->full_name)
@section('page-title','Lead Details')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('leads.index') }}">Leads</a></li>
<li class="breadcrumb-item active">{{ $lead->full_name }}</li>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h5 class="fw-bold mb-1">{{ $lead->full_name }} <span class="badge badge-status badge-{{ $lead->status }} ms-2">{{ str_replace('_',' ',$lead->status) }}</span></h5>
        <p class="subtitle">{{ $lead->position ?? 'Lead' }} @if($lead->company_name) at {{ $lead->company_name }} @endif</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        @if($lead->status !== 'converted')
        <form action="{{ route('leads.convert', $lead) }}" method="POST">@csrf
            <button class="btn btn-success" onclick="return confirm('Convert this lead into a customer and contact?')"><i class="bi bi-arrow-repeat me-2"></i>Convert to Customer</button>
        </form>
        @endif
        <a href="{{ route('leads.edit',$lead) }}" class="btn btn-primary"><i class="bi bi-pencil me-2"></i>Edit</a>
        <form action="{{ route('leads.destroy',$lead) }}" method="POST" id="del-lead">@csrf @method('DELETE')
            <button type="button" class="btn btn-outline-danger" onclick="confirmDelete('del-lead','{{ addslashes($lead->full_name) }}')"><i class="bi bi-trash me-2"></i>Delete</button>
        </form>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">Lead Information</div>
            <div class="card-body">
                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted">Email</dt><dd class="col-7">{{ $lead->email ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Phone</dt><dd class="col-7">{{ $lead->phone ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Company</dt><dd class="col-7">{{ $lead->company_name ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Source</dt><dd class="col-7">{{ $lead->source->name ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Owner</dt><dd class="col-7">{{ $lead->assignee->name ?? 'Unassigned' }}</dd>
                    <dt class="col-5 text-muted">Score</dt><dd class="col-7">{{ $lead->score }}/100</dd>
                    <dt class="col-5 text-muted">Est. Value</dt><dd class="col-7">{{ $lead->estimated_value ? '$'.number_format($lead->estimated_value,2) : '—' }}</dd>
                    <dt class="col-5 text-muted">Next Follow-up</dt><dd class="col-7">{{ $lead->next_follow_up?->format('M d, Y') ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Website</dt><dd class="col-7">@if($lead->website)<a href="{{ $lead->website }}" target="_blank">{{ $lead->website }}</a>@else — @endif</dd>
                    <dt class="col-5 text-muted">Address</dt><dd class="col-7">{{ collect([$lead->address,$lead->city,$lead->country])->filter()->implode(', ') ?: '—' }}</dd>
                    <dt class="col-5 text-muted">Created</dt><dd class="col-7">{{ $lead->created_at->format('M d, Y H:i') }}</dd>
                </dl>
            </div>
        </div>
        @if($lead->notes)
        <div class="card">
            <div class="card-header">Notes</div>
            <div class="card-body"><p class="mb-0" style="white-space:pre-wrap">{{ $lead->notes }}</p></div>
        </div>
        @endif
    </div>
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Activities</span>
                <a href="{{ route('activities.create', ['related_type' => 'App\\Models\\Lead', 'related_id' => $lead->id]) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Log Activity</a>
            </div>
            <div class="card-body">
                <div class="timeline">
                    @forelse($lead->activities->take(10) as $activity)
                        <div class="timeline-item">
                            <div class="d-flex justify-content-between gap-2">
                                <div>
                                    <div class="fw-semibold">{{ $activity->subject }}</div>
                                    <div class="small text-muted text-capitalize">{{ $activity->type }} • {{ $activity->status }} • {{ $activity->user->name ?? 'System' }}</div>
                                    @if($activity->description)<div class="small mt-1">{{ $activity->description }}</div>@endif
                                </div>
                                <div class="small text-muted text-nowrap">{{ $activity->scheduled_at?->format('M d, Y H:i') ?? $activity->created_at->format('M d, Y') }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No activities yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Tasks</span>
                <a href="{{ route('tasks.create', ['related_type' => 'App\\Models\\Lead', 'related_id' => $lead->id]) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Add Task</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th>Task</th><th>Assigned</th><th>Due</th><th>Status</th></tr></thead>
                        <tbody>
                        @forelse($lead->tasks->take(10) as $task)
                            <tr>
                                <td>{{ $task->title }}</td>
                                <td>{{ $task->assignee->name ?? '—' }}</td>
                                <td>{{ $task->due_date?->format('M d, Y') ?? '—' }}</td>
                                <td><span class="badge badge-status badge-{{ $task->status }}">{{ str_replace('_',' ',$task->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No tasks for this lead.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection