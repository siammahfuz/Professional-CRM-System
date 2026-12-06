@extends('layouts.app')
@section('title','Notifications')
@section('page-title','Notifications')
@section('breadcrumb')<li class="breadcrumb-item active">Notifications</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">Notifications</h5><p class="subtitle">Stay updated on assignments and activity.</p></div>
<form action="{{ route('notifications.readAll') }}" method="POST">@csrf<button class="btn btn-outline-primary">Mark all as read</button></form></div>
<div class="card"><div class="card-body p-0">
<div class="list-group list-group-flush">
@forelse($notifications as $n)
<div class="list-group-item d-flex justify-content-between align-items-start gap-3 {{ $n->read_at ? '' : 'bg-light' }}">
  <div>
    <div class="fw-semibold">{{ $n->data['title'] ?? 'Notification' }} @if(!$n->read_at)<span class="badge bg-primary ms-2">New</span>@endif</div>
    <div class="text-muted small">{{ $n->data['message'] ?? '' }}</div>
    <div class="text-muted small mt-1">{{ $n->created_at->diffForHumans() }}</div>
  </div>
  @if(!$n->read_at)
  <form action="{{ route('notifications.read',$n->id) }}" method="POST">@csrf<button class="btn btn-sm btn-outline-secondary">Mark read</button></form>
  @endif
</div>
@empty
<div class="empty-state"><i class="bi bi-bell"></i><div class="fw-semibold">No notifications</div></div>
@endforelse
</div>
</div>@if($notifications->hasPages())<div class="card-footer bg-white">{{ $notifications->links() }}</div>@endif</div>
@endsection