@extends('layouts.app')
@section('title','Add Company')
@section('page-title','Add Company')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('companies.index') }}">Companies</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')
<div class="card"><div class="card-header">Company Information</div><div class="card-body"><form method="POST" action="{{ route('companies.store') }}">@csrf @include('companies._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Create Company</button><a href="{{ route('companies.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>
@endsection