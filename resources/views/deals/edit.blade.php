@extends('layouts.app')
@section('title','Edit Deal')
@section('page-title','Edit Deal')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('deals.index') }}">Deals</a></li><li class="breadcrumb-item"><a href="{{ route('deals.show',$deal) }}">{{ $deal->title }}</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="card"><div class="card-header">Edit Deal</div><div class="card-body">
<form method="POST" action="{{ route('deals.update',$deal) }}">@csrf @method('PUT') @include('deals._form')
<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Update Deal</button><a href="{{ route('deals.show',$deal) }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>
@endsection