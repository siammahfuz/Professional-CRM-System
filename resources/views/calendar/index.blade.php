@extends('layouts.app')
@section('title','Calendar')
@section('page-title','Calendar')
@section('breadcrumb')<li class="breadcrumb-item active">Calendar</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">Calendar</h5><p class="subtitle">View tasks, meetings, and follow-ups by date.</p></div><div class="d-flex gap-2"><a href="{{ route('tasks.create') }}" class="btn btn-outline-primary">Add Task</a><a href="{{ route('activities.create') }}" class="btn btn-primary">Log Activity</a></div></div>
<div class="card"><div class="card-body"><div id="calendar"></div></div></div>
@endsection
@push('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
<style>.fc .fc-button-primary{background:#0d6efd;border-color:#0d6efd}.fc .fc-button-primary:hover{background:#0a58ca;border-color:#0a58ca}.fc .fc-daygrid-day.fc-day-today{background:#eff6ff}</style>
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
        initialView: 'dayGridMonth',
        headerToolbar: { left:'prev,next today', center:'title', right:'dayGridMonth,timeGridWeek,timeGridDay,listWeek' },
        height: 'auto',
        events: '{{ route("calendar.events") }}',
        eventClick: function(info){ if(info.event.url){ info.jsEvent.preventDefault(); window.location.href = info.event.url; } }
    });
    calendar.render();
});
</script>
@endpush