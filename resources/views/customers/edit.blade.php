@extends('layouts.app')
@section('title','Edit Customer')
@section('page-title','Edit Customer')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Customers</a></li><li class="breadcrumb-item"><a href="{{ route('customers.show',$customer) }}">{{ $customer->name }}</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="card"><div class="card-header">Edit Customer</div><div class="card-body">
<form method="POST" action="{{ route('customers.update',$customer) }}">@csrf @method('PUT') @include('customers._form')
<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Update Customer</button><a href="{{ route('customers.show',$customer) }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>
@endsection