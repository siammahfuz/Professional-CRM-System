@extends('layouts.app')
@section('title','Edit Activity')
@section('page-title','Edit Activity')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('activities.index') }}">Activities</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')<div class="card"><div class="card-header">Edit Activity</div><div class="card-body"><form method="POST" action="{{ route('activities.update',$activity) }}">@csrf @method('PUT') @include('activities._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Update Activity</button><a href="{{ route('activities.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>@endsection