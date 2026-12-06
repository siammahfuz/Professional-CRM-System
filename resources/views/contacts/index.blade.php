@extends('layouts.app')
@section('title','Contacts')
@section('page-title','Contacts')
@section('breadcrumb')<li class="breadcrumb-item active">Contacts</li>@endsection
@section('content')
<div class="page-header">
    <div><h5 class="fw-bold mb-1">Contacts</h5><p class="subtitle">Manage people and their communication details.</p></div>
    <a href="{{ route('contacts.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Add Contact</a>
</div>
<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-5"><label class="form-label mb-1">Search</label><input name="search" class="form-control" value="{{ request('search') }}" placeholder="Name, email, phone..."></div>
        <div class="col-md-4"><label class="form-label mb-1">Company</label><select name="company_id" class="form-select"><option value="">All Companies</option>@foreach($companies as $c)<option value="{{ $c->id }}" @selected(request('company_id')==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
        <div class="col-md-3 d-flex gap-2"><button class="btn btn-primary flex-fill">Filter</button><a href="{{ route('contacts.index') }}" class="btn btn-outline-secondary">Reset</a></div>
    </form>
</div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle">
<thead><tr><th>Name</th><th>Email / Phone</th><th>Company</th><th>Customer</th><th>Owner</th><th class="text-end">Actions</th></tr></thead>
<tbody>
@forelse($contacts as $contact)
<tr>
<td><a href="{{ route('contacts.show',$contact) }}" class="fw-semibold text-decoration-none">{{ $contact->full_name }}</a><div class="small text-muted">{{ $contact->designation ?? '—' }}</div></td>
<td><div>{{ $contact->email ?? '—' }}</div><div class="small text-muted">{{ $contact->phone ?? $contact->mobile ?? '' }}</div></td>
<td>{{ $contact->company->name ?? '—' }}</td>
<td>{{ $contact->customer->name ?? '—' }}</td>
<td>{{ $contact->owner->name ?? '—' }}</td>
<td class="text-end"><div class="d-inline-flex gap-1">
<a href="{{ route('contacts.show',$contact) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
<a href="{{ route('contacts.edit',$contact) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
<form action="{{ route('contacts.destroy',$contact) }}" method="POST" id="del-contact-{{ $contact->id }}">@csrf @method('DELETE')<button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-contact-{{ $contact->id }}','{{ addslashes($contact->full_name) }}')"><i class="bi bi-trash"></i></button></form>
</div></td>
</tr>
@empty
<tr><td colspan="6"><div class="empty-state"><i class="bi bi-person-lines-fill"></i><div class="fw-semibold">No contacts found</div></div></td></tr>
@endforelse
</tbody></table></div></div>
@if($contacts->hasPages())<div class="card-footer bg-white">{{ $contacts->links() }}</div>@endif
</div>
@endsection