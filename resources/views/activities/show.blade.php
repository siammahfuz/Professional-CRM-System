@extends('layouts.app')
@section('title',$activity->subject)
@section('page-title','Activity Details')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('activities.index') }}">Activities</a></li><li class="breadcrumb-item active">Details</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">{{ $activity->subject }}</h5><p class="subtitle text-capitalize">{{ str_replace('_',' ',$activity->type) }} • {{ $activity->status }}</p></div><div class="d-flex gap-2"><a href="{{ route('activities.edit',$activity) }}" class="btn btn-primary">Edit</a><form action="{{ route('activities.destroy',$activity) }}" method="POST" id="del-act">@csrf @method('DELETE')<button type="button" class="btn btn-outline-danger" onclick="confirmDelete('del-act','{{ addslashes($activity->subject) }}')">Delete</button></form></div></div>
<div class="card"><div class="card-body"><dl class="row mb-0">
<dt class="col-sm-3 text-muted">Type</dt><dd class="col-sm-9 text-capitalize">{{ str_replace('_',' ',$activity->type) }}</dd>
<dt class="col-sm-3 text-muted">Status</dt><dd class="col-sm-9"><span class="badge badge-status badge-{{ $activity->status }}">{{ $activity->status }}</span></dd>
<dt class="col-sm-3 text-muted">Owner</dt><dd class="col-sm-9">{{ $activity->user->name ?? '—' }}</dd>
<dt class="col-sm-3 text-muted">Assigned To</dt><dd class="col-sm-9">{{ $activity->assignee->name ?? '—' }}</dd>
<dt class="col-sm-3 text-muted">Scheduled</dt><dd class="col-sm-9">{{ $activity->scheduled_at?->format('M d, Y H:i') ?? '—' }}</dd>
<dt class="col-sm-3 text-muted">Completed</dt><dd class="col-sm-9">{{ $activity->completed_at?->format('M d, Y H:i') ?? '—' }}</dd>
<dt class="col-sm-3 text-muted">Outcome</dt><dd class="col-sm-9">{{ $activity->outcome ?? '—' }}</dd>
<dt class="col-sm-3 text-muted">Description</dt><dd class="col-sm-9" style="white-space:pre-wrap">{{ $activity->description ?? '—' }}</dd>
</dl></div></div>
@endsection