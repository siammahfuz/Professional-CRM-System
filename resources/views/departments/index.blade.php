@extends('layouts.app')
@section('title','Departments')
@section('page-title','Departments')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li><li class="breadcrumb-item active">Departments</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">Departments</h5><p class="subtitle">Organize users by department.</p></div><a href="{{ route('departments.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New Department</a></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Name</th><th>Description</th><th>Users</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse($departments as $d)<tr><td class="fw-semibold">{{ $d->name }}</td><td>{{ $d->description ?? '—' }}</td><td>{{ $d->users_count }}</td><td><span class="badge {{ $d->is_active?'bg-success-subtle text-success border':'bg-secondary-subtle text-secondary border' }}">{{ $d->is_active?'Active':'Inactive' }}</span></td>
<td class="text-end"><div class="d-inline-flex gap-1"><a href="{{ route('departments.edit',$d) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a><form action="{{ route('departments.destroy',$d) }}" method="POST" id="dd-{{ $d->id }}">@csrf @method('DELETE')<button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('dd-{{ $d->id }}','{{ addslashes($d->name) }}')"><i class="bi bi-trash"></i></button></form></div></td></tr>
@empty<tr><td colspan="5"><div class="empty-state"><i class="bi bi-diagram-3"></i><div class="fw-semibold">No departments found</div></div></td></tr>@endforelse
</tbody></table></div></div></div>
@endsection