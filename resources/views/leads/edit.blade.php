@extends('layouts.app')
@section('title','Edit Lead')
@section('page-title','Edit Lead')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('leads.index') }}">Leads</a></li>
<li class="breadcrumb-item"><a href="{{ route('leads.show',$lead) }}">{{ $lead->full_name }}</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header">Edit Lead</div>
    <div class="card-body">
        <form method="POST" action="{{ route('leads.update',$lead) }}">
            @csrf @method('PUT')
            @include('leads._form')
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-save me-2"></i>Update Lead</button>
                <a href="{{ route('leads.show',$lead) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection