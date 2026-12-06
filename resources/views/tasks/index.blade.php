@extends('layouts.app')
@section('title','Tasks')
@section('page-title','Tasks')
@section('breadcrumb')<li class="breadcrumb-item active">Tasks</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">Tasks</h5><p class="subtitle">Manage assignments, priorities, and due dates.</p></div><a href="{{ route('tasks.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Add Task</a></div>
<div class="filter-bar"><form method="GET" class="row g-2 align-items-end">
<div class="col-md-4"><label class="form-label mb-1">Search</label><input name="search" class="form-control" value="{{ request('search') }}" placeholder="Task title..."></div>
<div class="col-md-2"><label class="form-label mb-1">Status</label><select name="status" class="form-select"><option value="">All</option>@foreach(['pending','in_progress','completed','cancelled'] as $s)<option value="{{ $s }}" @selected(request('status')==$s)>{{ ucwords(str_replace('_',' ',$s)) }}</option>@endforeach</select></div>
<div class="col-md-2"><label class="form-label mb-1">Priority</label><select name="priority" class="form-select"><option value="">All</option>@foreach(['low','medium','high','urgent'] as $p)<option value="{{ $p }}" @selected(request('priority')==$p)>{{ ucfirst($p) }}</option>@endforeach</select></div>
<div class="col-md-2"><label class="form-label mb-1">Assigned To</label><select name="assigned_to" class="form-select"><option value="">All</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(request('assigned_to')==$u->id)>{{ $u->name }}</option>@endforeach</select></div>
<div class="col-md-2 d-flex gap-2"><button class="btn btn-primary flex-fill">Filter</button><a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Reset</a></div>
</form></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle">
<thead><tr><th>Task</th><th>Related To</th><th>Priority</th><th>Due Date</th><th>Assigned To</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
<tbody>@forelse($tasks as $task)
<tr>
<td><a href="{{ route('tasks.show',$task) }}" class="fw-semibold text-decoration-none">{{ $task->title }}</a></td>
<td class="small text-muted">{{ class_basename($task->related_type ?? '') }} {{ $task->related_id ? '#'.$task->related_id : '—' }}</td>
<td class="text-capitalize"><i class="bi bi-flag-fill priority-{{ $task->priority }} me-1"></i>{{ $task->priority }}</td>
<td class="{{ $task->due_date && $task->due_date->isPast() && !in_array($task->status,['completed','cancelled']) ? 'text-danger fw-semibold' : '' }}">{{ $task->due_date?->format('M d, Y') ?? '—' }}</td>
<td>{{ $task->assignee->name ?? '—' }}</td>
<td><span class="badge badge-status badge-{{ $task->status }}">{{ str_replace('_',' ',$task->status) }}</span></td>
<td class="text-end"><div class="d-inline-flex gap-1">
@if($task->status !== 'completed')<form action="{{ route('tasks.status',$task) }}" method="POST">@csrf<input type="hidden" name="status" value="completed"><button class="btn btn-sm btn-outline-success" title="Mark complete"><i class="bi bi-check2"></i></button></form>@endif
<a href="{{ route('tasks.edit',$task) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
<form action="{{ route('tasks.destroy',$task) }}" method="POST" id="del-task-{{ $task->id }}">@csrf @method('DELETE')<button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-task-{{ $task->id }}','{{ addslashes($task->title) }}')"><i class="bi bi-trash"></i></button></form>
</div></td></tr>
@empty<tr><td colspan="7"><div class="empty-state"><i class="bi bi-check2-square"></i><div class="fw-semibold">No tasks found</div></div></td></tr>@endforelse
</tbody></table></div></div>@if($tasks->hasPages())<div class="card-footer bg-white">{{ $tasks->links() }}</div>@endif</div>
@endsection