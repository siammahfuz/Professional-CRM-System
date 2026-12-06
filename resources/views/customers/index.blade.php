@extends('layouts.app')
@section('title','Customers')
@section('page-title','Customers')
@section('breadcrumb')<li class="breadcrumb-item active">Customers</li>@endsection
@section('content')
<div class="page-header">
    <div><h5 class="fw-bold mb-1">Customers</h5><p class="subtitle">Manage customer records and history.</p></div>
    <a href="{{ route('customers.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Add Customer</a>
</div>
<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4"><label class="form-label mb-1">Search</label><input name="search" class="form-control" value="{{ request('search') }}" placeholder="Name, email, phone..."></div>
        <div class="col-md-3"><label class="form-label mb-1">Status</label><select name="status" class="form-select"><option value="">All</option>@foreach(['active','inactive','churned'] as $s)<option value="{{ $s }}" @selected(request('status')==$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
        <div class="col-md-3"><label class="form-label mb-1">Category</label><select name="category" class="form-select"><option value="">All</option>@foreach($categories as $c)<option value="{{ $c }}" @selected(request('category')==$c)>{{ $c }}</option>@endforeach</select></div>
        <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary flex-fill">Filter</button><a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Reset</a></div>
    </form>
</div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle">
<thead><tr><th>Name</th><th>Contact</th><th>Category</th><th>Status</th><th>Owner</th><th>Invoices</th><th class="text-end">Actions</th></tr></thead>
<tbody>
@forelse($customers as $customer)
<tr>
<td><a href="{{ route('customers.show',$customer) }}" class="fw-semibold text-decoration-none">{{ $customer->name }}</a><div class="small text-muted">{{ $customer->company->name ?? ucfirst($customer->type) }}</div></td>
<td><div>{{ $customer->email ?? '—' }}</div><div class="small text-muted">{{ $customer->phone ?? '' }}</div></td>
<td>{{ $customer->category ?? '—' }}</td>
<td><span class="badge badge-status badge-{{ $customer->status }}">{{ $customer->status }}</span></td>
<td>{{ $customer->owner->name ?? '—' }}</td>
<td>{{ $customer->invoices_count }}</td>
<td class="text-end"><div class="d-inline-flex gap-1">
<a href="{{ route('customers.show',$customer) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
<a href="{{ route('customers.edit',$customer) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
<form action="{{ route('customers.destroy',$customer) }}" method="POST" id="del-cust-{{ $customer->id }}">@csrf @method('DELETE')<button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-cust-{{ $customer->id }}','{{ addslashes($customer->name) }}')"><i class="bi bi-trash"></i></button></form>
</div></td></tr>
@empty<tr><td colspan="7"><div class="empty-state"><i class="bi bi-people"></i><div class="fw-semibold">No customers found</div></div></td></tr>@endforelse
</tbody></table></div></div>@if($customers->hasPages())<div class="card-footer bg-white">{{ $customers->links() }}</div>@endif</div>
@endsection