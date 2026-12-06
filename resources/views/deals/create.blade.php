@extends('layouts.app')
@section('title','Add Deal')
@section('page-title','Add Deal')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('deals.index') }}">Deals</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')
<div class="card"><div class="card-header">Deal Information</div><div class="card-body">
<form method="POST" action="{{ route('deals.store') }}">@csrf @include('deals._form')
<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Create Deal</button><a href="{{ route('deals.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>
@endsection