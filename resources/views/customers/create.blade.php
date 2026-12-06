@extends('layouts.app')
@section('title','Add Customer')
@section('page-title','Add Customer')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Customers</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')
<div class="card"><div class="card-header">Customer Information</div><div class="card-body">
<form method="POST" action="{{ route('customers.store') }}">@csrf @include('customers._form')
<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Create Customer</button><a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>
@endsection