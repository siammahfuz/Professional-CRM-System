@extends('layouts.app')
@section('title','Lead Sources')
@section('page-title','Lead Sources')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('leads.index') }}">Leads</a></li><li class="breadcrumb-item active">Sources</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">Lead Sources</h5><p class="subtitle">Manage where your leads come from.</p></div><a href="{{ route('lead-sources.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New Source</a></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Name</th><th>Description</th><th>Leads</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse($sources as $s)<tr><td class="fw-semibold">{{ $s->name }}</td><td>{{ $s->description ?? '—' }}</td><td>{{ $s->leads_count }}</td><td><span class="badge {{ $s->is_active?'bg-success-subtle text-success border':'bg-secondary-subtle text-secondary border' }}">{{ $s->is_active?'Active':'Inactive' }}</span></td>
<td class="text-end"><div class="d-inline-flex gap-1"><a href="{{ route('lead-sources.edit',$s) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a><form action="{{ route('lead-sources.destroy',$s) }}" method="POST" id="dls-{{ $s->id }}">@csrf @method('DELETE')<button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('dls-{{ $s->id }}','{{ addslashes($s->name) }}')"><i class="bi bi-trash"></i></button></form></div></td></tr>
@empty<tr><td colspan="5"><div class="empty-state"><i class="bi bi-funnel"></i><div class="fw-semibold">No lead sources found</div></div></td></tr>@endforelse
</tbody></table></div></div>@if($sources->hasPages())<div class="card-footer bg-white">{{ $sources->links() }}</div>@endif</div>
@endsection