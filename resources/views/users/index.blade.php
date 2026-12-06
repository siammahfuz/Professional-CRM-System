@extends('layouts.app')
@section('title','Users')
@section('page-title','Users & Roles')
@section('breadcrumb')<li class="breadcrumb-item active">Users</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">Users</h5><p class="subtitle">Manage system users, roles, and access.</p></div>
<div class="d-flex gap-2"><a href="{{ route('roles.index') }}" class="btn btn-outline-primary">Roles</a><a href="{{ route('departments.index') }}" class="btn btn-outline-primary">Departments</a><a href="{{ route('teams.index') }}" class="btn btn-outline-primary">Teams</a><a href="{{ route('users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New User</a></div></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Department</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse($users as $u)<tr>
<td><div class="d-flex align-items-center gap-2"><img src="{{ $u->avatar_url }}" class="avatar-sm" alt="avatar"><div><div class="fw-semibold">{{ $u->name }}</div><div class="small text-muted">{{ $u->job_title ?? '—' }}</div></div></div></td>
<td>{{ $u->email }}</td><td>{{ $u->roles->pluck('name')->join(', ') ?: '—' }}</td><td>{{ $u->department->name ?? '—' }}</td>
<td><span class="badge {{ $u->is_active?'bg-success-subtle text-success border':'bg-secondary-subtle text-secondary border' }}">{{ $u->is_active?'Active':'Inactive' }}</span>@if($u->must_change_password)<span class="badge bg-warning-subtle text-warning border ms-1">Pwd change</span>@endif</td>
<td class="text-end"><div class="d-inline-flex gap-1"><a href="{{ route('users.edit',$u) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>@if(auth()->id() !== $u->id)<form action="{{ route('users.destroy',$u) }}" method="POST" id="du-{{ $u->id }}">@csrf @method('DELETE')<button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('du-{{ $u->id }}','{{ addslashes($u->name) }}')"><i class="bi bi-trash"></i></button></form>@endif</div></td>
</tr>@empty<tr><td colspan="6"><div class="empty-state"><i class="bi bi-people"></i><div class="fw-semibold">No users found</div></div></td></tr>@endforelse
</tbody></table></div></div>@if($users->hasPages())<div class="card-footer bg-white">{{ $users->links() }}</div>@endif</div>
@endsection