@extends('layouts.app')
@section('title',$company->name)
@section('page-title','Company Details')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('companies.index') }}">Companies</a></li><li class="breadcrumb-item active">{{ $company->name }}</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">{{ $company->name }}</h5><p class="subtitle">{{ $company->industry ?? 'Company' }} • {{ $company->website ?? $company->email ?? '' }}</p></div>
<div class="d-flex gap-2"><a href="{{ route('companies.edit',$company) }}" class="btn btn-primary">Edit</a><form action="{{ route('companies.destroy',$company) }}" method="POST" id="del-company">@csrf @method('DELETE')<button type="button" class="btn btn-outline-danger" onclick="confirmDelete('del-company','{{ addslashes($company->name) }}')">Delete</button></form></div></div>
<div class="row g-4">
<div class="col-lg-4"><div class="card mb-4"><div class="card-header">Company Info</div><div class="card-body"><dl class="row mb-0 small">
<dt class="col-5 text-muted">Email</dt><dd class="col-7">{{ $company->email ?? '—' }}</dd>
<dt class="col-5 text-muted">Phone</dt><dd class="col-7">{{ $company->phone ?? '—' }}</dd>
<dt class="col-5 text-muted">Website</dt><dd class="col-7">{{ $company->website ?? '—' }}</dd>
<dt class="col-5 text-muted">Owner</dt><dd class="col-7">{{ $company->owner->name ?? '—' }}</dd>
<dt class="col-5 text-muted">Address</dt><dd class="col-7">{{ collect([$company->address,$company->city,$company->state,$company->country])->filter()->implode(', ') ?: '—' }}</dd>
</dl></div></div>@if($company->notes)<div class="card"><div class="card-header">Notes</div><div class="card-body" style="white-space:pre-wrap">{{ $company->notes }}</div></div>@endif</div>
<div class="col-lg-8">
<div class="card mb-4"><div class="card-header">Contacts ({{ $company->contacts->count() }})</div><div class="card-body p-0"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Designation</th></tr></thead><tbody>
@forelse($company->contacts as $c)<tr><td><a href="{{ route('contacts.show',$c) }}">{{ $c->full_name }}</a></td><td>{{ $c->email ?? '—' }}</td><td>{{ $c->phone ?? '—' }}</td><td>{{ $c->designation ?? '—' }}</td></tr>@empty<tr><td colspan="4" class="text-center text-muted py-4">No contacts.</td></tr>@endforelse
</tbody></table></div></div></div>
<div class="card"><div class="card-header">Deals ({{ $company->deals->count() }})</div><div class="card-body p-0"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Title</th><th>Stage</th><th>Value</th><th>Status</th></tr></thead><tbody>
@forelse($company->deals as $d)<tr><td><a href="{{ route('deals.show',$d) }}">{{ $d->title }}</a></td><td>{{ $d->stage->name ?? '—' }}</td><td>${{ number_format($d->value,2) }}</td><td><span class="badge badge-status badge-{{ $d->status }}">{{ $d->status }}</span></td></tr>@empty<tr><td colspan="4" class="text-center text-muted py-4">No deals.</td></tr>@endforelse
</tbody></table></div></div></div>
</div></div>
@endsection