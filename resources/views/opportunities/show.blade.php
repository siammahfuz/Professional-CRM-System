@extends('layouts.app')
@section('title',$opportunity->name)
@section('page-title','Opportunity Details')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('opportunities.index') }}">Opportunities</a></li><li class="breadcrumb-item active">{{ $opportunity->name }}</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">{{ $opportunity->name }} <span class="badge badge-status badge-{{ $opportunity->status }} ms-2">{{ $opportunity->status }}</span></h5><p class="subtitle">Expected revenue: ${{ number_format($opportunity->expected_revenue,2) }} • {{ ucwords(str_replace('_',' ',$opportunity->stage)) }}</p></div>
<div class="d-flex gap-2"><a href="{{ route('opportunities.edit',$opportunity) }}" class="btn btn-primary">Edit</a><form action="{{ route('opportunities.destroy',$opportunity) }}" method="POST" id="del-opp">@csrf @method('DELETE')<button type="button" class="btn btn-outline-danger" onclick="confirmDelete('del-opp','{{ addslashes($opportunity->name) }}')">Delete</button></form></div></div>
<div class="row g-4">
<div class="col-lg-4"><div class="card"><div class="card-header">Details</div><div class="card-body"><dl class="row mb-0 small">
<dt class="col-5 text-muted">Customer</dt><dd class="col-7">{{ $opportunity->customer->name ?? '—' }}</dd>
<dt class="col-5 text-muted">Lead</dt><dd class="col-7">{{ $opportunity->lead->full_name ?? '—' }}</dd>
<dt class="col-5 text-muted">Owner</dt><dd class="col-7">{{ $opportunity->owner->name ?? '—' }}</dd>
<dt class="col-5 text-muted">Product</dt><dd class="col-7">{{ $opportunity->product->name ?? '—' }}</dd>
<dt class="col-5 text-muted">Probability</dt><dd class="col-7">{{ $opportunity->probability }}%</dd>
<dt class="col-5 text-muted">Expected Close</dt><dd class="col-7">{{ $opportunity->expected_close_date?->format('M d, Y') ?? '—' }}</dd>
<dt class="col-5 text-muted">Next Step</dt><dd class="col-7">{{ $opportunity->next_step ?? '—' }}</dd>
</dl>@if($opportunity->description)<hr><div style="white-space:pre-wrap">{{ $opportunity->description }}</div>@endif</div></div></div>
<div class="col-lg-8"><div class="card"><div class="card-header d-flex justify-content-between"><span>Activities</span><a href="{{ route('activities.create', ['related_type'=>'App\\Models\\Opportunity','related_id'=>$opportunity->id]) }}" class="btn btn-sm btn-outline-primary">Log Activity</a></div><div class="card-body"><div class="timeline">
@forelse($opportunity->activities->take(10) as $a)<div class="timeline-item"><div class="d-flex justify-content-between"><div><div class="fw-semibold">{{ $a->subject }}</div><div class="small text-muted text-capitalize">{{ $a->type }} • {{ $a->user->name ?? 'System' }}</div></div><div class="small text-muted">{{ $a->created_at->format('M d, Y') }}</div></div></div>
@empty<p class="text-muted mb-0">No activities yet.</p>@endforelse
</div></div></div></div></div>
@endsection