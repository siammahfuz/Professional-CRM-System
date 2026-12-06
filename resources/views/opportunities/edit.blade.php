@extends('layouts.app')
@section('title','Edit Opportunity')
@section('page-title','Edit Opportunity')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('opportunities.index') }}">Opportunities</a></li><li class="breadcrumb-item"><a href="{{ route('opportunities.show',$opportunity) }}">{{ $opportunity->name }}</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="card"><div class="card-header">Edit Opportunity</div><div class="card-body"><form method="POST" action="{{ route('opportunities.update',$opportunity) }}">@csrf @method('PUT') @include('opportunities._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Update Opportunity</button><a href="{{ route('opportunities.show',$opportunity) }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>
@endsection