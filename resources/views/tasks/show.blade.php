@extends('layouts.app')
@section('title',$task->title)
@section('page-title','Task Details')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('tasks.index') }}">Tasks</a></li><li class="breadcrumb-item active">Details</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">{{ $task->title }}</h5><p class="subtitle">Status: {{ str_replace('_',' ',$task->status) }}</p></div><div class="d-flex gap-2"><a href="{{ route('tasks.edit',$task) }}" class="btn btn-primary">Edit</a><form action="{{ route('tasks.destroy',$task) }}" method="POST" id="del-task">@csrf @method('DELETE')<button type="button" class="btn btn-outline-danger" onclick="confirmDelete('del-task','{{ addslashes($task->title) }}')">Delete</button></form></div></div>
<div class="card"><div class="card-body"><dl class="row mb-0">
<dt class="col-sm-3 text-muted">Assigned To</dt><dd class="col-sm-9">{{ $task->assignee->name ?? '—' }}</dd>
<dt class="col-sm-3 text-muted">Priority</dt><dd class="col-sm-9 text-capitalize">{{ $task->priority }}</dd>
<dt class="col-sm-3 text-muted">Status</dt><dd class="col-sm-9"><span class="badge badge-status badge-{{ $task->status }}">{{ str_replace('_',' ',$task->status) }}</span></dd>
<dt class="col-sm-3 text-muted">Due Date</dt><dd class="col-sm-9">{{ $task->due_date?->format('M d, Y') ?? '—' }}</dd>
<dt class="col-sm-3 text-muted">Related</dt><dd class="col-sm-9">{{ class_basename($task->related_type ?? '') }} {{ $task->related_id ? '#'.$task->related_id : '—' }}</dd>
<dt class="col-sm-3 text-muted">Description</dt><dd class="col-sm-9" style="white-space:pre-wrap">{{ $task->description ?? '—' }}</dd>
</dl></div></div>
@endsection