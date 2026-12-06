@extends('layouts.app')
@section('title','New Invoice')
@section('page-title','New Invoice')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('invoices.index') }}">Invoices</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')<div class="card"><div class="card-header">Invoice Details</div><div class="card-body"><form method="POST" action="{{ route('invoices.store') }}">@csrf @include('invoices._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Save Invoice</button><a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>@endsection