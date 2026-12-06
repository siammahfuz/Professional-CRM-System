@extends('layouts.app')
@section('title','Add Product')
@section('page-title','Add Product')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')<div class="card"><div class="card-header">Product Information</div><div class="card-body"><form method="POST" action="{{ route('products.store') }}">@csrf @include('products._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Create Product</button><a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>@endsection