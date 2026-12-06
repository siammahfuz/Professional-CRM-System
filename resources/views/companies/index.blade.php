@extends('layouts.app')
@section('title','Companies')
@section('page-title','Companies')
@section('breadcrumb')<li class="breadcrumb-item active">Companies</li>@endsection
@section('content')
<div class="page-header">
    <div><h5 class="fw-bold mb-1">Companies</h5><p class="subtitle">Organization profiles and related records.</p></div>
    <a href="{{ route('companies.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Add Company</a>
</div>
<div class="filter-bar"><form method="GET" class="row g-2 align-items-end"><div class="col-md-9"><label class="form-label mb-1">Search</label><input name="search" class="form-control" value="{{ request('search') }}" placeholder="Name, email, industry..."></div><div class="col-md-3 d-flex gap-2"><button class="btn btn-primary flex-fill">Filter</button><a href="{{ route('companies.index') }}" class="btn btn-outline-secondary">Reset</a></div></form></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle">
<thead><tr><th>Company</th><th>Industry</th><th>Contacts</th><th>Customers</th><th>Deals</th><th>Owner</th><th class="text-end">Actions</th></tr></thead>
<tbody>@forelse($companies as $company)
<tr>
<td><a href="{{ route('companies.show',$company) }}" class="fw-semibold text-decoration-none">{{ $company->name }}</a><div class="small text-muted">{{ $company->email ?? $company->website ?? '—' }}</div></td>
<td>{{ $company->industry ?? '—' }}</td><td>{{ $company->contacts_count }}</td><td>{{ $company->customers_count }}</td><td>{{ $company->deals_count }}</td><td>{{ $company->owner->name ?? '—' }}</td>
<td class="text-end"><div class="d-inline-flex gap-1"><a href="{{ route('companies.show',$company) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a><a href="{{ route('companies.edit',$company) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
<form action="{{ route('companies.destroy',$company) }}" method="POST" id="del-co-{{ $company->id }}">@csrf @method('DELETE')<button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-co-{{ $company->id }}','{{ addslashes($company->name) }}')"><i class="bi bi-trash"></i></button></form></div></td>
</tr>
@empty<tr><td colspan="7"><div class="empty-state"><i class="bi bi-buildings"></i><div class="fw-semibold">No companies found</div></div></td></tr>@endforelse
</tbody></table></div></div>@if($companies->hasPages())<div class="card-footer bg-white">{{ $companies->links() }}</div>@endif</div>
@endsection