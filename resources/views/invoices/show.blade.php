@extends('layouts.app')
@section('title',$invoice->invoice_number)
@section('page-title','Invoice Details')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('invoices.index') }}">Invoices</a></li><li class="breadcrumb-item active">{{ $invoice->invoice_number }}</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">{{ $invoice->invoice_number }} <span class="badge badge-status badge-{{ $invoice->status }} ms-2">{{ str_replace('_',' ',$invoice->status) }}</span></h5><p class="subtitle">{{ $invoice->subject ?? 'Invoice' }} • {{ $invoice->customer->name ?? 'No customer' }}</p></div>
<div class="d-flex gap-2 flex-wrap"><a href="{{ route('invoices.pdf',$invoice) }}" class="btn btn-outline-secondary"><i class="bi bi-file-pdf me-2"></i>Download PDF</a><a href="{{ route('invoices.edit',$invoice) }}" class="btn btn-primary">Edit</a><form action="{{ route('invoices.destroy',$invoice) }}" method="POST" id="del-inv">@csrf @method('DELETE')<button type="button" class="btn btn-outline-danger" onclick="confirmDelete('del-inv','{{ $invoice->invoice_number }}')">Delete</button></form></div></div>
<div class="row g-4">
<div class="col-lg-4"><div class="card mb-4"><div class="card-header">Details</div><div class="card-body"><dl class="row mb-0 small">
<dt class="col-5 text-muted">Customer</dt><dd class="col-7">{{ $invoice->customer->name ?? '—' }}</dd>
<dt class="col-5 text-muted">Issue Date</dt><dd class="col-7">{{ $invoice->issue_date->format('M d, Y') }}</dd>
<dt class="col-5 text-muted">Due Date</dt><dd class="col-7">{{ $invoice->due_date?->format('M d, Y') ?? '—' }}</dd>
<dt class="col-5 text-muted">Amount Paid</dt><dd class="col-7">${{ number_format($invoice->amount_paid,2) }}</dd>
<dt class="col-5 text-muted">Balance</dt><dd class="col-7 fw-semibold">${{ number_format($invoice->balance,2) }}</dd>
</dl></div></div>
<div class="card"><div class="card-header">Update Status / Payment</div><div class="card-body"><form action="{{ route('invoices.status',$invoice) }}" method="POST">@csrf
<div class="mb-2"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['draft','sent','paid','partially_paid','overdue','cancelled'] as $s)<option value="{{ $s }}" @selected($invoice->status==$s)>{{ ucwords(str_replace('_',' ',$s)) }}</option>@endforeach</select></div>
<div class="mb-3"><label class="form-label">Amount Paid</label><input type="number" step="0.01" name="amount_paid" class="form-control" value="{{ $invoice->amount_paid }}"></div>
<button class="btn btn-primary w-100">Update</button></form></div></div></div>
<div class="col-lg-8"><div class="card"><div class="card-header">Items</div><div class="card-body p-0"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Description</th><th>Qty</th><th>Unit Price</th><th class="text-end">Line Total</th></tr></thead><tbody>
@foreach($invoice->items as $item)<tr><td>{{ $item->description }}</td><td>{{ rtrim(rtrim(number_format($item->quantity,2),'0'),'.') }}</td><td>${{ number_format($item->unit_price,2) }}</td><td class="text-end">${{ number_format($item->line_total,2) }}</td></tr>@endforeach
</tbody></table></div></div>
<div class="card-body border-top"><div class="row justify-content-end"><div class="col-md-5">
<div class="d-flex justify-content-between mb-1"><span class="text-muted">Subtotal</span><span>${{ number_format($invoice->subtotal,2) }}</span></div>
<div class="d-flex justify-content-between mb-1"><span class="text-muted">Discount</span><span>- ${{ number_format($invoice->discount_mode=='percent' ? ($invoice->subtotal * $invoice->discount_value/100) : $invoice->discount_value,2) }}</span></div>
<div class="d-flex justify-content-between mb-1"><span class="text-muted">Tax ({{ number_format($invoice->tax_rate,2) }}%)</span><span>${{ number_format($invoice->tax_amount,2) }}</span></div>
<div class="d-flex justify-content-between fs-5 fw-bold border-top pt-2"><span>Total</span><span>${{ number_format($invoice->total,2) }}</span></div>
<div class="d-flex justify-content-between text-success"><span>Paid</span><span>${{ number_format($invoice->amount_paid,2) }}</span></div>
<div class="d-flex justify-content-between fw-semibold"><span>Balance</span><span>${{ number_format($invoice->balance,2) }}</span></div>
</div></div>
@if($invoice->terms)<div class="mt-4"><div class="fw-semibold mb-1">Terms</div><div class="text-muted" style="white-space:pre-wrap">{{ $invoice->terms }}</div></div>@endif
</div></div></div></div>
@endsection