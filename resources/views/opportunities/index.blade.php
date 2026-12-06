@extends('layouts.app')
@section('title','Opportunities')
@section('page-title','Opportunities')
@section('breadcrumb')<li class="breadcrumb-item active">Opportunities</li>@endsection
@section('content')
<div class="page-header">
    <div><h5 class="fw-bold mb-1">Opportunities</h5><p class="subtitle">Track potential revenue and sales forecasts.</p></div>
    <a href="{{ route('opportunities.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Add Opportunity</a>
</div>
<div class="filter-bar"><form method="GET" class="row g-2 align-items-end">
<div class="col-md-5"><label class="form-label mb-1">Search</label><input name="search" class="form-control" value="{{ request('search') }}" placeholder="Opportunity name..."></div>
<div class="col-md-2"><label class="form-label mb-1">Stage</label><select name="stage" class="form-select"><option value="">All</option>@foreach(['prospecting','qualification','proposal','negotiation','closed_won','closed_lost'] as $s)<option value="{{ $s }}" @selected(request('stage')==$s)>{{ ucwords(str_replace('_',' ',$s)) }}</option>@endforeach</select></div>
<div class="col-md-2"><label class="form-label mb-1">Status</label><select name="status" class="form-select"><option value="">All</option>@foreach(['open','won','lost'] as $s)<option value="{{ $s }}" @selected(request('status')==$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
<div class="col-md-3 d-flex gap-2"><button class="btn btn-primary flex-fill">Filter</button><a href="{{ route('opportunities.index') }}" class="btn btn-outline-secondary">Reset</a></div>
</form></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle">
<thead><tr><th>Name</th><th>Customer</th><th>Stage</th><th>Expected Revenue</th><th>Probability</th><th>Close Date</th><th>Owner</th><th class="text-end">Actions</th></tr></thead>
<tbody>@forelse($opportunities as $o)
<tr>
<td><a href="{{ route('opportunities.show',$o) }}" class="fw-semibold text-decoration-none">{{ $o->name }}</a></td>
<td>{{ $o->customer->name ?? '—' }}</td>
<td><span class="badge bg-light text-dark border text-capitalize">{{ str_replace('_',' ',$o->stage) }}</span></td>
<td>${{ number_format($o->expected_revenue,2) }}</td>
<td>{{ $o->probability }}%</td>
<td>{{ $o->expected_close_date?->format('M d, Y') ?? '—' }}</td>
<td>{{ $o->owner->name ?? '—' }}</td>
<td class="text-end"><div class="d-inline-flex gap-1"><a href="{{ route('opportunities.show',$o) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a><a href="{{ route('opportunities.edit',$o) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
<form action="{{ route('opportunities.destroy',$o) }}" method="POST" id="del-opp-{{ $o->id }}">@csrf @method('DELETE')<button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-opp-{{ $o->id }}','{{ addslashes($o->name) }}')"><i class="bi bi-trash"></i></button></form></div></td>
</tr>
@empty<tr><td colspan="8"><div class="empty-state"><i class="bi bi-bullseye"></i><div class="fw-semibold">No opportunities found</div></div></td></tr>@endforelse
</tbody></table></div></div>@if($opportunities->hasPages())<div class="card-footer bg-white">{{ $opportunities->links() }}</div>@endif</div>
@endsection