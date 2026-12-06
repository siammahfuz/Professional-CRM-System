@extends('layouts.app')
@section('title','Deals')
@section('page-title','Deals')
@section('breadcrumb')<li class="breadcrumb-item active">Deals</li>@endsection
@section('content')
<div class="page-header">
    <div><h5 class="fw-bold mb-1">Deals</h5><p class="subtitle">Track deal values, stages, and outcomes.</p></div>
    <div class="d-flex gap-2"><a href="{{ route('deals.pipeline') }}" class="btn btn-outline-primary"><i class="bi bi-kanban me-2"></i>Pipeline Board</a><a href="{{ route('deals.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Add Deal</a></div>
</div>
<div class="filter-bar"><form method="GET" class="row g-2 align-items-end">
<div class="col-md-4"><label class="form-label mb-1">Search</label><input name="search" class="form-control" value="{{ request('search') }}" placeholder="Deal title..."></div>
<div class="col-md-2"><label class="form-label mb-1">Status</label><select name="status" class="form-select"><option value="">All</option>@foreach(['open','won','lost'] as $s)<option value="{{ $s }}" @selected(request('status')==$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
<div class="col-md-2"><label class="form-label mb-1">Stage</label><select name="pipeline_stage_id" class="form-select"><option value="">All</option>@foreach($stages as $st)<option value="{{ $st->id }}" @selected(request('pipeline_stage_id')==$st->id)>{{ $st->name }}</option>@endforeach</select></div>
<div class="col-md-2"><label class="form-label mb-1">Owner</label><select name="owner_id" class="form-select"><option value="">All</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(request('owner_id')==$u->id)>{{ $u->name }}</option>@endforeach</select></div>
<div class="col-md-2 d-flex gap-2"><button class="btn btn-primary flex-fill">Filter</button><a href="{{ route('deals.index') }}" class="btn btn-outline-secondary">Reset</a></div>
</form></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle">
<thead><tr><th>Deal</th><th>Customer/Company</th><th>Stage</th><th>Value</th><th>Owner</th><th>Close Date</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
<tbody>@forelse($deals as $deal)
<tr>
<td><a href="{{ route('deals.show',$deal) }}" class="fw-semibold text-decoration-none">{{ $deal->title }}</a></td>
<td>{{ $deal->customer->name ?? $deal->company->name ?? '—' }}</td>
<td><span class="badge rounded-pill" style="background:{{ $deal->stage->color ?? '#6c757d' }}20;color:{{ $deal->stage->color ?? '#6c757d' }};border:1px solid {{ $deal->stage->color ?? '#6c757d' }}40">{{ $deal->stage->name ?? '—' }}</span></td>
<td class="fw-semibold">${{ number_format($deal->value,2) }}</td>
<td>{{ $deal->owner->name ?? '—' }}</td>
<td>{{ $deal->expected_close_date?->format('M d, Y') ?? '—' }}</td>
<td><span class="badge badge-status badge-{{ $deal->status }}">{{ $deal->status }}</span></td>
<td class="text-end"><div class="d-inline-flex gap-1"><a href="{{ route('deals.show',$deal) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a><a href="{{ route('deals.edit',$deal) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
<form action="{{ route('deals.destroy',$deal) }}" method="POST" id="del-deal-{{ $deal->id }}">@csrf @method('DELETE')<button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-deal-{{ $deal->id }}','{{ addslashes($deal->title) }}')"><i class="bi bi-trash"></i></button></form></div></td>
</tr>
@empty<tr><td colspan="8"><div class="empty-state"><i class="bi bi-briefcase"></i><div class="fw-semibold">No deals found</div></div></td></tr>@endforelse
</tbody></table></div></div>@if($deals->hasPages())<div class="card-footer bg-white">{{ $deals->links() }}</div>@endif</div>
@endsection