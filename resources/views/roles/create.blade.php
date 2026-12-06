@extends('layouts.app')
@section('title','New Role') @section('page-title','New Role')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('roles.index') }}">Roles</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')<div class="card"><div class="card-body"><form method="POST" action="{{ route('roles.store') }}">@csrf @include('roles._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Save Role</button><a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>@endsection