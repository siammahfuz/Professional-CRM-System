@extends('layouts.app')
@section('title','Edit Company')
@section('page-title','Edit Company')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('companies.index') }}">Companies</a></li><li class="breadcrumb-item"><a href="{{ route('companies.show',$company) }}">{{ $company->name }}</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="card"><div class="card-header">Edit Company</div><div class="card-body"><form method="POST" action="{{ route('companies.update',$company) }}">@csrf @method('PUT') @include('companies._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Update Company</button><a href="{{ route('companies.show',$company) }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>
@endsection