@extends('layouts.app')
@section('title','Add Lead')
@section('page-title','Add Lead')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('leads.index') }}">Leads</a></li>
<li class="breadcrumb-item active">Create</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header">Lead Information</div>
    <div class="card-body">
        <form method="POST" action="{{ route('leads.store') }}">
            @csrf
            @include('leads._form')
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-save me-2"></i>Create Lead</button>
                <a href="{{ route('leads.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection