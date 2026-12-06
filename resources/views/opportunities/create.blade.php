@extends('layouts.app')
@section('title','Add Opportunity')
@section('page-title','Add Opportunity')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('opportunities.index') }}">Opportunities</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')
<div class="card"><div class="card-header">Opportunity Information</div><div class="card-body"><form method="POST" action="{{ route('opportunities.store') }}">@csrf @include('opportunities._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Create Opportunity</button><a href="{{ route('opportunities.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>
@endsection