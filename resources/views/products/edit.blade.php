@extends('layouts.app')
@section('title','Edit Product')
@section('page-title','Edit Product')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')<div class="card"><div class="card-header">Edit Product</div><div class="card-body"><form method="POST" action="{{ route('products.update',$product) }}">@csrf @method('PUT') @include('products._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Update Product</button><a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>@endsection