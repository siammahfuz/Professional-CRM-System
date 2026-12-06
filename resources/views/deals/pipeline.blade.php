@extends('layouts.app')
@section('title','Sales Pipeline')
@section('page-title','Sales Pipeline')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('deals.index') }}">Deals</a></li><li class="breadcrumb-item active">Pipeline</li>@endsection
@section('content')
<div class="page-header">
    <div><h5 class="fw-bold mb-1">Sales Pipeline</h5><p class="subtitle">Drag and drop deals between stages to update progress.</p></div>
    <div class="d-flex gap-2"><a href="{{ route('pipeline-stages.index') }}" class="btn btn-outline-secondary"><i class="bi bi-sliders me-2"></i>Manage Stages</a><a href="{{ route('deals.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Add Deal</a></div>
</div>
<div class="kanban-board" id="kanbanBoard">
    @foreach($stages as $stage)
    <div class="kanban-col" data-stage-id="{{ $stage->id }}">
        <div class="kanban-col-header">
            <div><span class="d-inline-block rounded-circle me-2" style="width:10px;height:10px;background:{{ $stage->color }}"></span>{{ $stage->name }} <span class="text-muted fw-normal">({{ $stage->deals->count() }})</span></div>
            <div class="small text-muted">${{ number_format($stage->deals->sum('value'),0) }}</div>
        </div>
        <div class="kanban-col-body dropzone" data-stage-id="{{ $stage->id }}">
            @foreach($stage->deals as $deal)
            <div class="kanban-card" draggable="true" data-deal-id="{{ $deal->id }}">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <a href="{{ route('deals.show',$deal) }}" class="title text-decoration-none">{{ $deal->title }}</a>
                    <span class="badge text-bg-light border">${{ number_format($deal->value,0) }}</span>
                </div>
                <div class="meta mb-2">{{ $deal->customer->name ?? $deal->company->name ?? 'No customer' }}</div>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="meta"><i class="bi bi-person me-1"></i>{{ $deal->owner->name ?? 'Unassigned' }}</div>
                    <div class="meta"><i class="bi bi-calendar3 me-1"></i>{{ $deal->expected_close_date?->format('M d') ?? '—' }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
</div>
@endsection
@push('scripts')
<script>
let dragged = null;
document.querySelectorAll('.kanban-card').forEach(card => {
    card.addEventListener('dragstart', e => { dragged = card; card.style.opacity='.5'; });
    card.addEventListener('dragend', e => { card.style.opacity='1'; });
});
document.querySelectorAll('.dropzone').forEach(zone => {
    zone.addEventListener('dragover', e => { e.preventDefault(); zone.style.background='#e7f0ff'; });
    zone.addEventListener('dragleave', e => { zone.style.background=''; });
    zone.addEventListener('drop', async e => {
        e.preventDefault(); zone.style.background='';
        if(!dragged) return;
        zone.appendChild(dragged);
        const dealId = dragged.dataset.dealId;
        const stageId = zone.dataset.stageId;
        try {
            const res = await fetch(`{{ url('/deals') }}/${dealId}/stage`, {
                method:'POST',
                headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,'Accept':'application/json'},
                body: JSON.stringify({pipeline_stage_id: stageId, position: 0})
            });
            if(!res.ok) throw new Error('Failed');
        } catch(err) { alert('Could not update deal stage. Please refresh and try again.'); }
    });
});
</script>
@endpush