@extends('layouts.app')
@section('title','Edit Email Template')
@section('page-title','Edit Email Template')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('email-templates.index') }}">Email Templates</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')<div class="card"><div class="card-body"><form method="POST" action="{{ route('email-templates.update',$template) }}">@csrf @method('PUT') @include('email_templates._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Update Template</button><a href="{{ route('email-templates.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>@endsection