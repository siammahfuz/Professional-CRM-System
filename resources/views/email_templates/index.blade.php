@extends('layouts.app')
@section('title','Email Templates')
@section('page-title','Email Templates')
@section('breadcrumb')<li class="breadcrumb-item active">Email Templates</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">Email Templates</h5><p class="subtitle">Reusable templates and email activity logging.</p></div><a href="{{ route('email-templates.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New Template</a></div>
<div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>Email sending requires SMTP configuration in <code>.env</code>. You can log email activity from a template's detail page.</div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Name</th><th>Subject</th><th>Category</th><th>Status</th><th>Updated</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse($templates as $t)<tr><td><a class="fw-semibold text-decoration-none" href="{{ route('email-templates.show',$t) }}">{{ $t->name }}</a></td><td>{{ $t->subject }}</td><td>{{ $t->category ?? '—' }}</td><td><span class="badge {{ $t->is_active?'bg-success-subtle text-success border':'bg-secondary-subtle text-secondary border' }}">{{ $t->is_active?'Active':'Inactive' }}</span></td><td>{{ $t->updated_at->format('M d, Y') }}</td>
<td class="text-end"><div class="d-inline-flex gap-1"><a href="{{ route('email-templates.edit',$t) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a><form action="{{ route('email-templates.destroy',$t) }}" method="POST" id="del-et-{{ $t->id }}">@csrf @method('DELETE')<button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-et-{{ $t->id }}','{{ addslashes($t->name) }}')"><i class="bi bi-trash"></i></button></form></div></td></tr>
@empty<tr><td colspan="6"><div class="empty-state"><i class="bi bi-envelope-paper"></i><div class="fw-semibold">No templates found</div></div></td></tr>@endforelse
</tbody></table></div></div>@if($templates->hasPages())<div class="card-footer bg-white">{{ $templates->links() }}</div>@endif</div>
@endsection