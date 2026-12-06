@extends('layouts.app')
@section('title','Audit Logs')
@section('page-title','Audit Logs')
@section('breadcrumb')<li class="breadcrumb-item active">Audit Logs</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">Audit Logs</h5><p class="subtitle">Track important actions across the CRM.</p></div></div>
<div class="filter-bar"><form method="GET" class="row g-2 align-items-end"><div class="col-md-4"><label class="form-label mb-1">Search</label><input name="search" class="form-control" value="{{ request('search') }}" placeholder="Description..."></div><div class="col-md-3"><label class="form-label mb-1">Action</label><input name="action" class="form-control" value="{{ request('action') }}" placeholder="created, updated..."></div><div class="col-md-3"><label class="form-label mb-1">User</label><select name="user_id" class="form-select"><option value="">All users</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(request('user_id')==$u->id)>{{ $u->name }}</option>@endforeach</select></div><div class="col-md-2 d-flex gap-2"><button class="btn btn-primary flex-fill">Filter</button><a href="{{ route('audit-logs.index') }}" class="btn btn-outline-secondary">Reset</a></div></form></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Time</th><th>User</th><th>Action</th><th>Description</th><th>IP</th></tr></thead><tbody>
@forelse($logs as $log)<tr><td class="text-nowrap">{{ $log->created_at->format('M d, Y H:i') }}</td><td>{{ $log->user->name ?? 'System' }}</td><td><span class="badge bg-light text-dark border text-capitalize">{{ $log->action }}</span></td><td>{{ $log->description }}</td><td class="text-muted small">{{ $log->ip_address ?? '—' }}</td></tr>
@empty<tr><td colspan="5"><div class="empty-state"><i class="bi bi-shield-check"></i><div class="fw-semibold">No audit logs found</div></div></td></tr>@endforelse
</tbody></table></div></div>@if($logs->hasPages())<div class="card-footer bg-white">{{ $logs->links() }}</div>@endif</div>
@endsection