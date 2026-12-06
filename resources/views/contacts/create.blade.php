@extends('layouts.app')
@section('title','Add Contact')
@section('page-title','Add Contact')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('contacts.index') }}">Contacts</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')
<div class="card"><div class="card-header">Contact Information</div><div class="card-body">
<form method="POST" action="{{ route('contacts.store') }}">@csrf @include('contacts._form')
<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Create Contact</button><a href="{{ route('contacts.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
</form></div></div>
@endsection