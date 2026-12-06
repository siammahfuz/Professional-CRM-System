@extends('layouts.app')
@section('title','New Quotation')
@section('page-title','New Quotation')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('quotations.index') }}">Quotations</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')
<div class="card"><div class="card-header">Quotation Details</div><div class="card-body">
<form method="POST" action="{{ route('quotations.store') }}">@csrf
@include('quotations._form')
<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Save Quotation</button><a href="{{ route('quotations.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
</form></div></div>
@endsection