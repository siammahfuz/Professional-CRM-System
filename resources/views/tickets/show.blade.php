@extends('layouts.app')
@section('title',$ticket->ticket_number)
@section('page-title','Ticket Details')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('tickets.index') }}">Tickets</a></li><li class="breadcrumb-item active">{{ $ticket->ticket_number }}</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">{{ $ticket->ticket_number }} <span class="badge badge-status badge-{{ $ticket->status }} ms-2">{{ str_replace('_',' ',$ticket->status) }}</span></h5><p class="subtitle">{{ $ticket->subject }}</p></div><div class="d-flex gap-2"><a href="{{ route('tickets.edit',$ticket) }}" class="btn btn-primary">Edit</a><form action="{{ route('tickets.destroy',$ticket) }}" method="POST" id="del-ticket">@csrf @method('DELETE')<button type="button" class="btn btn-outline-danger" onclick="confirmDelete('del-ticket','{{ $ticket->ticket_number }}')">Delete</button></form></div></div>
<div class="row g-4">
<div class="col-lg-4"><div class="card"><div class="card-header">Ticket Info</div><div class="card-body"><dl class="row mb-0 small">
<dt class="col-5 text-muted">Customer</dt><dd class="col-7">{{ $ticket->customer->name ?? '—' }}</dd>
<dt class="col-5 text-muted">Contact</dt><dd class="col-7">{{ $ticket->contact->full_name ?? '—' }}</dd>
<dt class="col-5 text-muted">Assigned To</dt><dd class="col-7">{{ $ticket->assignee->name ?? '—' }}</dd>
<dt class="col-5 text-muted">Priority</dt><dd class="col-7 text-capitalize">{{ $ticket->priority }}</dd>
<dt class="col-5 text-muted">Department</dt><dd class="col-7">{{ $ticket->department ?? '—' }}</dd>
<dt class="col-5 text-muted">Due</dt><dd class="col-7">{{ $ticket->due_at?->format('M d, Y H:i') ?? '—' }}</dd>
<dt class="col-5 text-muted">Created</dt><dd class="col-7">{{ $ticket->created_at->format('M d, Y H:i') }}</dd>
</dl><hr><div class="fw-semibold mb-1">Description</div><div style="white-space:pre-wrap">{{ $ticket->description }}</div></div></div></div>
<div class="col-lg-8">
<div class="card mb-4"><div class="card-header">Comments / Responses</div><div class="card-body">
@forelse($ticket->comments as $c)
<div class="border rounded-3 p-3 mb-3 {{ $c->is_internal ? 'bg-warning-subtle' : 'bg-light' }}">
<div class="d-flex justify-content-between mb-2"><div class="fw-semibold">{{ $c->user->name ?? 'System' }} @if($c->is_internal)<span class="badge bg-warning text-dark ms-2">Internal</span>@endif</div><div class="small text-muted">{{ $c->created_at->format('M d, Y H:i') }}</div></div>
<div style="white-space:pre-wrap">{{ $c->body }}</div>
</div>
@empty<p class="text-muted">No comments yet.</p>@endforelse
</div></div>
<div class="card"><div class="card-header">Add Response</div><div class="card-body"><form action="{{ route('tickets.comment',$ticket) }}" method="POST">@csrf
<div class="mb-3"><textarea name="body" class="form-control" rows="4" placeholder="Write a response..." required></textarea></div>
<div class="d-flex justify-content-between align-items-center"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_internal" value="1" id="is_internal"><label class="form-check-label" for="is_internal">Internal note</label></div><button class="btn btn-primary">Post Comment</button></div>
</form></div></div>
</div></div>
@endsection