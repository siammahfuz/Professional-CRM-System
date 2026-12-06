@extends('layouts.app')
@section('title',$product->name)
@section('page-title','Product Details')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li><li class="breadcrumb-item active">{{ $product->name }}</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">{{ $product->name }}</h5><p class="subtitle">{{ $product->sku ?? 'No SKU' }} • {{ ucfirst($product->type) }}</p></div><div class="d-flex gap-2"><a href="{{ route('products.edit',$product) }}" class="btn btn-primary">Edit</a></div></div>
<div class="card"><div class="card-body"><dl class="row mb-0"><dt class="col-sm-3 text-muted">Category</dt><dd class="col-sm-9">{{ $product->category->name ?? '—' }}</dd><dt class="col-sm-3 text-muted">Price</dt><dd class="col-sm-9">${{ number_format($product->price,2) }} / {{ $product->unit }}</dd><dt class="col-sm-3 text-muted">Cost</dt><dd class="col-sm-9">{{ $product->cost ? '$'.number_format($product->cost,2) : '—' }}</dd><dt class="col-sm-3 text-muted">Tax Rate</dt><dd class="col-sm-9">{{ number_format($product->tax_rate,2) }}%</dd><dt class="col-sm-3 text-muted">Description</dt><dd class="col-sm-9" style="white-space:pre-wrap">{{ $product->description ?? '—' }}</dd></dl></div></div>
@endsection