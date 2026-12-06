@extends('layouts.app')
@section('title','Teams')
@section('page-title','Teams')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li><li class="breadcrumb-item active">Teams</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">Teams</h5><p class="subtitle">Group users into teams.</p></div><a href="{{ route('teams.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New Team</a></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Name</th><th>Department</th><th>Manager</th><th>Members</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse($teams as $t)<tr><td class="fw-semibold">{{ $t->name }}</td><td>{{ $t->department->name ?? '—' }}</td><td>{{ $t->manager->name ?? '—' }}</td><td>{{ $t->members_count }}</td><td><span class="badge {{ $t->is_active?'bg-success-subtle text-success border':'bg-secondary-subtle text-secondary border' }}">{{ $t->is_active?'Active':'Inactive' }}</span></td>
<td class="text-end"><div class="d-inline-flex gap-1"><a href="{{ route('teams.edit',$t) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a><form action="{{ route('teams.destroy',$t) }}" method="POST" id="dt-{{ $t->id }}">@csrf @method('DELETE')<button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('dt-{{ $t->id }}','{{ addslashes($t->name) }}')"><i class="bi bi-trash"></i></button></form></div></td></tr>
@empty<tr><td colspan="6"><div class="empty-state"><i class="bi bi-people"></i><div class="fw-semibold">No teams found</div></div></td></tr>@endforelse
</tbody></table></div></div></div>
@endsection