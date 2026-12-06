@extends('layouts.app')
@section('title','Edit Task')
@section('page-title','Edit Task')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('tasks.index') }}">Tasks</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')<div class="card"><div class="card-header">Edit Task</div><div class="card-body"><form method="POST" action="{{ route('tasks.update',$task) }}">@csrf @method('PUT') @include('tasks._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Update Task</button><a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>@endsection