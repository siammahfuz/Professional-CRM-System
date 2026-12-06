@extends('layouts.app')
@section('title','New User') @section('page-title','New User')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')<div class="card"><div class="card-body"><form method="POST" action="{{ route('users.store') }}">@csrf @include('users._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Create User</button><a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>@endsection