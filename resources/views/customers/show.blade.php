@extends('layouts.app')
@section('title',$customer->name)
@section('page-title','Customer Details')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Customers</a></li><li class="breadcrumb-item active">{{ $customer->name }}</li>@endsection
@section('content')
<div class="page-header">
    <div><h5 class="fw-bold mb-1">{{ $customer->name }} <span class="badge badge-status badge-{{ $customer->status }} ms-2">{{ $customer->status }}</span></h5><p class="subtitle">{{ $customer->category ?? ucfirst($customer->type) }} • {{ $customer->email ?? 'No email' }}</p></div>
    <div class="d-flex gap-2"><a href="{{ route('customers.edit',$customer) }}" class="btn btn-primary"><i class="bi bi-pencil me-2"></i>Edit</a>
    <form action="{{ route('customers.destroy',$customer) }}" method="POST" id="del-customer">@csrf @method('DELETE')<button type="button" class="btn btn-outline-danger" onclick="confirmDelete('del-customer','{{ addslashes($customer->name) }}')">Delete</button></form></div>
</div>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card mb-4"><div class="card-header">Customer Info</div><div class="card-body"><dl class="row mb-0 small">
            <dt class="col-5 text-muted">Email</dt><dd class="col-7">{{ $customer->email ?? '—' }}</dd>
            <dt class="col-5 text-muted">Phone</dt><dd class="col-7">{{ $customer->phone ?? '—' }}</dd>
            <dt class="col-5 text-muted">Company</dt><dd class="col-7">{{ $customer->company->name ?? '—' }}</dd>
            <dt class="col-5 text-muted">Owner</dt><dd class="col-7">{{ $customer->owner->name ?? '—' }}</dd>
            <dt class="col-5 text-muted">Industry</dt><dd class="col-7">{{ $customer->industry ?? '—' }}</dd>
            <dt class="col-5 text-muted">Tax #</dt><dd class="col-7">{{ $customer->tax_number ?? '—' }}</dd>
            <dt class="col-5 text-muted">Address</dt><dd class="col-7">{{ collect([$customer->address,$customer->city,$customer->state,$customer->country])->filter()->implode(', ') ?: '—' }}</dd>
        </dl></div></div>
        <div class="card"><div class="card-header">Summary</div><div class="card-body">
            <div class="d-flex justify-content-between mb-2"><span class="text-muted">Contacts</span><span class="fw-semibold">{{ $customer->contacts->count() }}</span></div>
            <div class="d-flex justify-content-between mb-2"><span class="text-muted">Deals</span><span class="fw-semibold">{{ $customer->deals->count() }}</span></div>
            <div class="d-flex justify-content-between mb-2"><span class="text-muted">Invoices</span><span class="fw-semibold">{{ $customer->invoices->count() }}</span></div>
            <div class="d-flex justify-content-between"><span class="text-muted">Total Revenue</span><span class="fw-semibold text-success">${{ number_format($customer->total_revenue,2) }}</span></div>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card mb-4"><div class="card-header">Contacts</div><div class="card-body p-0"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Designation</th></tr></thead><tbody>
        @forelse($customer->contacts as $c)<tr><td><a href="{{ route('contacts.show',$c) }}">{{ $c->full_name }}</a></td><td>{{ $c->email ?? '—' }}</td><td>{{ $c->phone ?? '—' }}</td><td>{{ $c->designation ?? '—' }}</td></tr>
        @empty<tr><td colspan="4" class="text-center text-muted py-4">No contacts.</td></tr>@endforelse
        </tbody></table></div></div></div>

        <div class="card mb-4"><div class="card-header">Invoices</div><div class="card-body p-0"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>#</th><th>Issue Date</th><th>Due</th><th>Total</th><th>Status</th></tr></thead><tbody>
        @forelse($customer->invoices as $inv)<tr><td><a href="{{ route('invoices.show',$inv) }}">{{ $inv->invoice_number }}</a></td><td>{{ $inv->issue_date->format('M d, Y') }}</td><td>{{ $inv->due_date?->format('M d, Y') ?? '—' }}</td><td>${{ number_format($inv->total,2) }}</td><td><span class="badge badge-status badge-{{ $inv->status }}">{{ str_replace('_',' ',$inv->status) }}</span></td></tr>
        @empty<tr><td colspan="5" class="text-center text-muted py-4">No invoices.</td></tr>@endforelse
        </tbody></table></div></div></div>

        <div class="card"><div class="card-header">Recent Activities</div><div class="card-body"><div class="timeline">
        @forelse($customer->activities->take(8) as $a)<div class="timeline-item"><div class="d-flex justify-content-between"><div><div class="fw-semibold">{{ $a->subject }}</div><div class="small text-muted text-capitalize">{{ $a->type }} • {{ $a->user->name ?? 'System' }}</div></div><div class="small text-muted">{{ $a->created_at->format('M d, Y') }}</div></div></div>
        @empty<p class="text-muted mb-0">No activities yet.</p>@endforelse
        </div></div></div>
    </div>
</div>
@endsection