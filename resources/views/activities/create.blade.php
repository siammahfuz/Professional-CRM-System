@extends('layouts.app')
@section('title','Log Activity')
@section('page-title','Log Activity')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('activities.index') }}">Activities</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')<div class="card"><div class="card-header">Activity Details</div><div class="card-body"><form method="POST" action="{{ route('activities.store') }}">@csrf @include('activities._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Save Activity</button><a href="{{ route('activities.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>@endsection