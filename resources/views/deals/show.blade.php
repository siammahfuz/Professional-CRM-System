@extends('layouts.app')
@section('title',$deal->title)
@section('page-title','Deal Details')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('deals.index') }}">Deals</a></li><li class="breadcrumb-item active">{{ $deal->title }}</li>@endsection
@section('content')
<div class="page-header">
<div><h5 class="fw-bold mb-1">{{ $deal->title }} <span class="badge badge-status badge-{{ $deal->status }} ms-2">{{ $deal->status }}</span></h5><p class="subtitle">${{ number_format($deal->value,2) }} • {{ $deal->stage->name ?? 'No stage' }}</p></div>
<div class="d-flex gap-2"><a href="{{ route('deals.edit',$deal) }}" class="btn btn-primary">Edit</a><form action="{{ route('deals.destroy',$deal) }}" method="POST" id="del-deal">@csrf @method('DELETE')<button type="button" class="btn btn-outline-danger" onclick="confirmDelete('del-deal','{{ addslashes($deal->title) }}')">Delete</button></form></div>
</div>
<div class="row g-4">
<div class="col-lg-4"><div class="card"><div class="card-header">Deal Info</div><div class="card-body"><dl class="row mb-0 small">
<dt class="col-5 text-muted">Customer</dt><dd class="col-7">{{ $deal->customer->name ?? '—' }}</dd>
<dt class="col-5 text-muted">Company</dt><dd class="col-7">{{ $deal->company->name ?? '—' }}</dd>
<dt class="col-5 text-muted">Contact</dt><dd class="col-7">{{ $deal->contact->full_name ?? '—' }}</dd>
<dt class="col-5 text-muted">Owner</dt><dd class="col-7">{{ $deal->owner->name ?? '—' }}</dd>
<dt class="col-5 text-muted">Probability</dt><dd class="col-7">{{ $deal->probability }}%</dd>
<dt class="col-5 text-muted">Expected Close</dt><dd class="col-7">{{ $deal->expected_close_date?->format('M d, Y') ?? '—' }}</dd>
<dt class="col-5 text-muted">Actual Close</dt><dd class="col-7">{{ $deal->actual_close_date?->format('M d, Y') ?? '—' }}</dd>
<dt class="col-5 text-muted">Lost Reason</dt><dd class="col-7">{{ $deal->lost_reason ?? '—' }}</dd>
</dl>@if($deal->notes)<hr><div style="white-space:pre-wrap">{{ $deal->notes }}</div>@endif</div></div></div>
<div class="col-lg-8">
<div class="card mb-4"><div class="card-header d-flex justify-content-between"><span>Activities</span><a href="{{ route('activities.create', ['related_type'=>'App\\Models\\Deal','related_id'=>$deal->id]) }}" class="btn btn-sm btn-outline-primary">Log Activity</a></div><div class="card-body"><div class="timeline">
@forelse($deal->activities->take(10) as $a)<div class="timeline-item"><div class="d-flex justify-content-between"><div><div class="fw-semibold">{{ $a->subject }}</div><div class="small text-muted text-capitalize">{{ $a->type }} • {{ $a->user->name ?? 'System' }}</div></div><div class="small text-muted">{{ $a->created_at->format('M d, Y') }}</div></div></div>
@empty<p class="text-muted mb-0">No activities.</p>@endforelse
</div></div></div>
<div class="card"><div class="card-header">Quotations</div><div class="card-body p-0"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead><tbody>
@forelse($deal->quotations as $q)<tr><td><a href="{{ route('quotations.show',$q) }}">{{ $q->quote_number }}</a></td><td>{{ $q->customer->name ?? '—' }}</td><td>${{ number_format($q->total,2) }}</td><td><span class="badge badge-status badge-{{ $q->status }}">{{ $q->status }}</span></td></tr>
@empty<tr><td colspan="4" class="text-center text-muted py-4">No quotations.</td></tr>@endforelse
</tbody></table></div></div></div>
</div></div>
@endsection