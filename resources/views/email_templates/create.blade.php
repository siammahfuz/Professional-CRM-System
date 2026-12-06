@extends('layouts.app')
@section('title','New Email Template')
@section('page-title','New Email Template')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('email-templates.index') }}">Email Templates</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')<div class="card"><div class="card-body"><form method="POST" action="{{ route('email-templates.store') }}">@csrf @include('email_templates._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Save Template</button><a href="{{ route('email-templates.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>@endsection