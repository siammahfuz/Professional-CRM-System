@extends('layouts.app')
@section('title','Add Task')
@section('page-title','Add Task')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('tasks.index') }}">Tasks</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')<div class="card"><div class="card-header">Task Details</div><div class="card-body"><form method="POST" action="{{ route('tasks.store') }}">@csrf @include('tasks._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Create Task</button><a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>@endsection