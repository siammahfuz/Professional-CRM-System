@extends('layouts.app')
@section('title','Product Categories')
@section('page-title','Product Categories')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li><li class="breadcrumb-item active">Categories</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">Product Categories</h5><p class="subtitle">Organize products and services.</p></div><a href="{{ route('product-categories.create') }}" class="btn btn-primary">Add Category</a></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Name</th><th>Description</th><th>Products</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse($categories as $c)<tr><td class="fw-semibold">{{ $c->name }}</td><td>{{ $c->description ?? '—' }}</td><td>{{ $c->products_count }}</td><td><span class="badge {{ $c->is_active?'bg-success-subtle text-success border':'bg-secondary-subtle text-secondary border' }}">{{ $c->is_active?'Active':'Inactive' }}</span></td>
<td class="text-end"><div class="d-inline-flex gap-1"><a href="{{ route('product-categories.edit',$c) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a><form action="{{ route('product-categories.destroy',$c) }}" method="POST" id="del-cat-{{ $c->id }}">@csrf @method('DELETE')<button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-cat-{{ $c->id }}','{{ addslashes($c->name) }}')"><i class="bi bi-trash"></i></button></form></div></td></tr>
@empty<tr><td colspan="5"><div class="empty-state"><i class="bi bi-tags"></i><div class="fw-semibold">No categories</div></div></td></tr>@endforelse
</tbody></table></div></div></div>
@endsection