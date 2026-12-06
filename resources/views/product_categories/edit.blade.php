@extends('layouts.app')
@section('title','Edit Category')
@section('page-title','Edit Category')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('product-categories.index') }}">Categories</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')<div class="card"><div class="card-body"><form method="POST" action="{{ route('product-categories.update',$category) }}">@csrf @method('PUT') @include('product_categories._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Update</button><a href="{{ route('product-categories.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>@endsection