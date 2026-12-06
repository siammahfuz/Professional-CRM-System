@extends('layouts.app')
@section('title','New Ticket')
@section('page-title','New Ticket')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('tickets.index') }}">Tickets</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')<div class="card"><div class="card-header">Ticket Details</div><div class="card-body"><form method="POST" action="{{ route('tickets.store') }}">@csrf @include('tickets._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Create Ticket</button><a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>@endsection