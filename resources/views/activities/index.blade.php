@extends('layouts.app')
@section('title','Activities')
@section('page-title','Activities')
@section('breadcrumb')<li class="breadcrumb-item active">Activities</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">Activities</h5><p class="subtitle">Log calls, meetings, emails, and follow-ups.</p></div><a href="{{ route('activities.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Log Activity</a></div>
<div class="filter-bar"><form method="GET" class="row g-2 align-items-end"><div class="col-md-5"><label class="form-label mb-1">Search</label><input name="search" class="form-control" value="{{ request('search') }}" placeholder="Subject..."></div><div class="col-md-2"><label class="form-label mb-1">Type</label><select name="type" class="form-select"><option value="">All</option>@foreach(['call','meeting','email','note','follow_up','other'] as $t)<option value="{{ $t }}" @selected(request('type')==$t)>{{ ucwords(str_replace('_',' ',$t)) }}</option>@endforeach</select></div><div class="col-md-2"><label class="form-label mb-1">Status</label><select name="status" class="form-select"><option value="">All</option>@foreach(['planned','completed','cancelled'] as $s)<option value="{{ $s }}" @selected(request('status')==$s)>{{ ucfirst($s) }}</option>@endforeach</select></div><div class="col-md-3 d-flex gap-2"><button class="btn btn-primary flex-fill">Filter</button><a href="{{ route('activities.index') }}" class="btn btn-outline-secondary">Reset</a></div></form></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Subject</th><th>Type</th><th>Related To</th><th>Assigned To</th><th>Scheduled</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse($activities as $a)
<tr>
<td><a class="fw-semibold text-decoration-none" href="{{ route('activities.show',$a) }}">{{ $a->subject }}</a><div class="small text-muted">{{ Str::limit($a->description,50) }}</div></td>
<td class="text-capitalize">{{ str_replace('_',' ',$a->type) }}</td>
<td>@if($a->related) <span class="small text-muted">{{ class_basename($a->related_type) }}</span> @else — @endif</td>
<td>{{ $a->assignee->name ?? $a->user->name ?? '—' }}</td>
<td>{{ $a->scheduled_at?->format('M d, Y H:i') ?? '—' }}</td>
<td><span class="badge badge-status badge-{{ $a->status }}">{{ ucfirst($a->status) }}</span></td>
<td class="text-end"><div class="d-inline-flex gap-1"><a href="{{ route('activities.show',$a) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a><a href="{{ route('activities.edit',$a) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a><form action="{{ route('activities.destroy',$a) }}" method="POST" id="da-{{ $a->id }}">@csrf @method('DELETE')<button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('da-{{ $a->id }}','{{ addslashes($a->subject) }}')"><i class="bi bi-trash"></i></button></form></div></td>
</tr>
@empty<tr><td colspan="7"><div class="empty-state"><i class="bi bi-activity"></i><div class="fw-semibold">No activities found</div></div></td></tr>@endforelse
</tbody></table></div></div>@if($activities->hasPages())<div class="card-footer bg-white">{{ $activities->links() }}</div>@endif</div>
@endsection