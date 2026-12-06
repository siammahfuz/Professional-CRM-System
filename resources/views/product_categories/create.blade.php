@extends('layouts.app')
@section('title','Add Category')
@section('page-title','Add Category')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('product-categories.index') }}">Categories</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')<div class="card"><div class="card-body"><form method="POST" action="{{ route('product-categories.store') }}">@csrf @include('product_categories._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Save</button><a href="{{ route('product-categories.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>@endsection