@extends('layouts.app')
@section('title','Edit Contact')
@section('page-title','Edit Contact')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('contacts.index') }}">Contacts</a></li><li class="breadcrumb-item"><a href="{{ route('contacts.show',$contact) }}">{{ $contact->full_name }}</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="card"><div class="card-header">Edit Contact</div><div class="card-body">
<form method="POST" action="{{ route('contacts.update',$contact) }}">@csrf @method('PUT') @include('contacts._form')
<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Update Contact</button><a href="{{ route('contacts.show',$contact) }}" class="btn btn-outline-secondary">Cancel</a></div>
</form></div></div>
@endsection