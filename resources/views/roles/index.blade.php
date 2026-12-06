@extends('layouts.app')
@section('title','Roles')
@section('page-title','Roles & Permissions')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li><li class="breadcrumb-item active">Roles</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">Roles</h5><p class="subtitle">Define roles and assign permissions.</p></div><a href="{{ route('roles.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New Role</a></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Role</th><th>Users</th><th>Permissions</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse($roles as $role)<tr><td class="fw-semibold">{{ $role->name }}</td><td>{{ $role->users_count }}</td><td><span class="text-muted small">{{ $role->permissions->pluck('name')->take(5)->join(', ') }}@if($role->permissions->count()>5) +{{ $role->permissions->count()-5 }} more @endif</span></td>
<td class="text-end"><div class="d-inline-flex gap-1">@if($role->name!=='Super Admin')<a href="{{ route('roles.edit',$role) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>@endif @if(!in_array($role->name,['Super Admin','Admin']))<form action="{{ route('roles.destroy',$role) }}" method="POST" id="dr-{{ $role->id }}">@csrf @method('DELETE')<button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('dr-{{ $role->id }}','{{ addslashes($role->name) }}')"><i class="bi bi-trash"></i></button></form>@endif</div></td></tr>
@empty<tr><td colspan="4"><div class="empty-state"><i class="bi bi-shield-lock"></i><div class="fw-semibold">No roles found</div></div></td></tr>@endforelse
</tbody></table></div></div></div>
@endsection