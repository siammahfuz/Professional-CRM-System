@extends('layouts.app')
@section('title',$contact->full_name)
@section('page-title','Contact Details')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('contacts.index') }}">Contacts</a></li><li class="breadcrumb-item active">{{ $contact->full_name }}</li>@endsection
@section('content')
<div class="page-header">
    <div><h5 class="fw-bold mb-1">{{ $contact->full_name }}</h5><p class="subtitle">{{ $contact->designation ?? 'Contact' }} @if($contact->company) • {{ $contact->company->name }} @endif</p></div>
    <div class="d-flex gap-2"><a href="{{ route('contacts.edit',$contact) }}" class="btn btn-primary"><i class="bi bi-pencil me-2"></i>Edit</a>
    <form action="{{ route('contacts.destroy',$contact) }}" method="POST" id="del-contact">@csrf @method('DELETE')<button type="button" class="btn btn-outline-danger" onclick="confirmDelete('del-contact','{{ addslashes($contact->full_name) }}')">Delete</button></form></div>
</div>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card"><div class="card-header">Contact Info</div><div class="card-body">
            <dl class="row mb-0 small">
                <dt class="col-5 text-muted">Email</dt><dd class="col-7">{{ $contact->email ?? '—' }}</dd>
                <dt class="col-5 text-muted">Phone</dt><dd class="col-7">{{ $contact->phone ?? '—' }}</dd>
                <dt class="col-5 text-muted">Mobile</dt><dd class="col-7">{{ $contact->mobile ?? '—' }}</dd>
                <dt class="col-5 text-muted">Company</dt><dd class="col-7">{{ $contact->company->name ?? '—' }}</dd>
                <dt class="col-5 text-muted">Customer</dt><dd class="col-7">@if($contact->customer)<a href="{{ route('customers.show',$contact->customer) }}">{{ $contact->customer->name }}</a>@else — @endif</dd>
                <dt class="col-5 text-muted">Owner</dt><dd class="col-7">{{ $contact->owner->name ?? '—' }}</dd>
                <dt class="col-5 text-muted">Birthday</dt><dd class="col-7">{{ $contact->birthday?->format('M d, Y') ?? '—' }}</dd>
                <dt class="col-5 text-muted">Address</dt><dd class="col-7">{{ collect([$contact->address,$contact->city,$contact->country])->filter()->implode(', ') ?: '—' }}</dd>
            </dl>
        </div></div>
        @if($contact->notes)<div class="card mt-4"><div class="card-header">Notes</div><div class="card-body" style="white-space:pre-wrap">{{ $contact->notes }}</div></div>@endif
    </div>
    <div class="col-lg-8">
        <div class="card mb-4"><div class="card-header">Related Deals</div><div class="card-body p-0"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Title</th><th>Stage</th><th>Value</th><th>Status</th></tr></thead><tbody>
        @forelse($contact->deals as $deal)
            <tr><td><a href="{{ route('deals.show',$deal) }}">{{ $deal->title }}</a></td><td>{{ $deal->stage->name ?? '—' }}</td><td>${{ number_format($deal->value,2) }}</td><td><span class="badge badge-status badge-{{ $deal->status }}">{{ $deal->status }}</span></td></tr>
        @empty<tr><td colspan="4" class="text-center text-muted py-4">No deals linked.</td></tr>@endforelse
        </tbody></table></div></div></div>
        <div class="card"><div class="card-header d-flex justify-content-between"><span>Activities</span><a href="{{ route('activities.create', ['related_type'=>'App\\Models\\Contact','related_id'=>$contact->id]) }}" class="btn btn-sm btn-outline-primary">Log Activity</a></div><div class="card-body"><div class="timeline">
        @forelse($contact->activities->take(10) as $a)
            <div class="timeline-item"><div class="d-flex justify-content-between"><div><div class="fw-semibold">{{ $a->subject }}</div><div class="small text-muted text-capitalize">{{ $a->type }} • {{ $a->user->name ?? 'System' }}</div></div><div class="small text-muted">{{ $a->created_at->format('M d, Y') }}</div></div></div>
        @empty <p class="text-muted mb-0">No activities yet.</p> @endforelse
        </div></div></div>
    </div>
</div>
@endsection