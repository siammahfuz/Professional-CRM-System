@extends('layouts.app')
@section('title','Edit Quotation')
@section('page-title','Edit Quotation')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('quotations.index') }}">Quotations</a></li><li class="breadcrumb-item"><a href="{{ route('quotations.show',$quotation) }}">{{ $quotation->quote_number }}</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="card"><div class="card-header">Edit Quotation</div><div class="card-body">
<form method="POST" action="{{ route('quotations.update',$quotation) }}">@csrf @method('PUT')
@include('quotations._form')
<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Update Quotation</button><a href="{{ route('quotations.show',$quotation) }}" class="btn btn-outline-secondary">Cancel</a></div>
</form></div></div>
@endsection