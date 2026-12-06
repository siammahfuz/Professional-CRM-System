@extends('layouts.app')
@section('title',$quotation->quote_number)
@section('page-title','Quotation Details')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('quotations.index') }}">Quotations</a></li><li class="breadcrumb-item active">{{ $quotation->quote_number }}</li>@endsection
@section('content')
<div class="page-header">
<div><h5 class="fw-bold mb-1">{{ $quotation->quote_number }} <span class="badge badge-status badge-{{ $quotation->status }} ms-2">{{ $quotation->status }}</span></h5><p class="subtitle">{{ $quotation->subject ?? 'Quotation' }} • {{ $quotation->customer->name ?? 'No customer' }}</p></div>
<div class="d-flex gap-2 flex-wrap">
<a href="{{ route('quotations.pdf',$quotation) }}" class="btn btn-outline-secondary"><i class="bi bi-file-pdf me-2"></i>Download PDF</a>
<a href="{{ route('quotations.edit',$quotation) }}" class="btn btn-primary">Edit</a>
<form action="{{ route('quotations.destroy',$quotation) }}" method="POST" id="del-quote">@csrf @method('DELETE')<button type="button" class="btn btn-outline-danger" onclick="confirmDelete('del-quote','{{ $quotation->quote_number }}')">Delete</button></form>
</div>
</div>
<div class="row g-4">
<div class="col-lg-4">
<div class="card mb-4"><div class="card-header">Details</div><div class="card-body"><dl class="row mb-0 small">
<dt class="col-5 text-muted">Customer</dt><dd class="col-7">{{ $quotation->customer->name ?? '—' }}</dd>
<dt class="col-5 text-muted">Deal</dt><dd class="col-7">{{ $quotation->deal->title ?? '—' }}</dd>
<dt class="col-5 text-muted">Issue Date</dt><dd class="col-7">{{ $quotation->issue_date->format('M d, Y') }}</dd>
<dt class="col-5 text-muted">Valid Until</dt><dd class="col-7">{{ $quotation->valid_until?->format('M d, Y') ?? '—' }}</dd>
<dt class="col-5 text-muted">Created By</dt><dd class="col-7">{{ $quotation->creator->name ?? '—' }}</dd>
</dl></div></div>
<div class="card"><div class="card-header">Update Status</div><div class="card-body">
<form action="{{ route('quotations.status',$quotation) }}" method="POST" class="d-flex gap-2">@csrf
<select name="status" class="form-select">@foreach(['draft','sent','accepted','rejected','expired'] as $s)<option value="{{ $s }}" @selected($quotation->status==$s)>{{ ucfirst($s) }}</option>@endforeach</select>
<button class="btn btn-primary">Update</button>
</form></div></div>
</div>
<div class="col-lg-8">
<div class="card"><div class="card-header">Items</div><div class="card-body p-0"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Description</th><th>Qty</th><th>Unit Price</th><th class="text-end">Line Total</th></tr></thead><tbody>
@foreach($quotation->items as $item)<tr><td>{{ $item->description }}@if($item->product)<div class="small text-muted">{{ $item->product->name }}</div>@endif</td><td>{{ rtrim(rtrim(number_format($item->quantity,2), '0'),'.') }}</td><td>${{ number_format($item->unit_price,2) }}</td><td class="text-end">${{ number_format($item->line_total,2) }}</td></tr>@endforeach
</tbody></table></div></div>
<div class="card-body border-top"><div class="row justify-content-end"><div class="col-md-5">
<div class="d-flex justify-content-between mb-1"><span class="text-muted">Subtotal</span><span>${{ number_format($quotation->subtotal,2) }}</span></div>
<div class="d-flex justify-content-between mb-1"><span class="text-muted">Discount</span><span>- ${{ number_format($quotation->discount_mode=='percent' ? ($quotation->subtotal * $quotation->discount_value/100) : $quotation->discount_value,2) }}</span></div>
<div class="d-flex justify-content-between mb-1"><span class="text-muted">Tax ({{ number_format($quotation->tax_rate,2) }}%)</span><span>${{ number_format($quotation->tax_amount,2) }}</span></div>
<div class="d-flex justify-content-between fs-5 fw-bold border-top pt-2"><span>Total</span><span>${{ number_format($quotation->total,2) }}</span></div>
</div></div>
@if($quotation->terms)<div class="mt-4"><div class="fw-semibold mb-1">Terms</div><div class="text-muted" style="white-space:pre-wrap">{{ $quotation->terms }}</div></div>@endif
@if($quotation->notes)<div class="mt-3"><div class="fw-semibold mb-1">Notes</div><div class="text-muted" style="white-space:pre-wrap">{{ $quotation->notes }}</div></div>@endif
</div></div></div></div>
@endsection