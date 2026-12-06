@extends('layouts.app')
@section('title','Edit Ticket')
@section('page-title','Edit Ticket')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('tickets.index') }}">Tickets</a></li><li class="breadcrumb-item"><a href="{{ route('tickets.show',$ticket) }}">{{ $ticket->ticket_number }}</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')<div class="card"><div class="card-header">Edit Ticket</div><div class="card-body"><form method="POST" action="{{ route('tickets.update',$ticket) }}">@csrf @method('PUT') @include('tickets._form')<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Update Ticket</button><a href="{{ route('tickets.show',$ticket) }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>@endsection