<!doctype html>
<html>
<head>
<meta charset="utf-8">
<style>
body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#222;}
.header{display:flex;justify-content:space-between;margin-bottom:24px;}
.brand{font-size:22px;font-weight:bold;color:#0d6efd;}
.muted{color:#666;}
table{width:100%;border-collapse:collapse;margin-top:16px;}
th,td{padding:10px;border-bottom:1px solid #ddd;text-align:left;}
th{background:#f5f8fc;}
.text-right{text-align:right;}
.totals{width:280px;margin-left:auto;margin-top:16px;}
.totals td{padding:6px;border:none;}
.total-row{font-size:14px;font-weight:bold;border-top:2px solid #333;}
</style>
</head>
<body>
<table style="border:none;margin:0"><tr>
<td style="border:none;padding:0"><div class="brand">CRM System</div><div class="muted">{{ config('app.name') }}</div></td>
<td style="border:none;padding:0;text-align:right"><div style="font-size:20px;font-weight:bold">QUOTATION</div><div>{{ $quotation->quote_number }}</div><div class="muted">Issue: {{ $quotation->issue_date->format('Y-m-d') }}</div><div class="muted">Valid Until: {{ $quotation->valid_until?->format('Y-m-d') ?? '—' }}</div></td>
</tr></table>
<hr style="margin:18px 0;border:0;border-top:1px solid #ddd;">
<table style="border:none"><tr>
<td style="border:none;padding:0;width:50%"><strong>Bill To:</strong><br>{{ $quotation->customer->name ?? '—' }}<br><span class="muted">{{ $quotation->customer->email ?? '' }}<br>{{ $quotation->customer->phone ?? '' }}<br>{{ collect([$quotation->customer->address ?? null,$quotation->customer->city ?? null,$quotation->customer->country ?? null])->filter()->implode(', ') }}</span></td>
<td style="border:none;padding:0;width:50%;text-align:right"><strong>Status:</strong> {{ strtoupper($quotation->status) }}<br><strong>Subject:</strong> {{ $quotation->subject ?? '—' }}</td>
</tr></table>
<table>
<thead><tr><th>Description</th><th class="text-right">Qty</th><th class="text-right">Unit Price</th><th class="text-right">Amount</th></tr></thead>
<tbody>
@foreach($quotation->items as $item)
<tr><td>{{ $item->description }}</td><td class="text-right">{{ rtrim(rtrim(number_format($item->quantity,2),'0'),'.') }}</td><td class="text-right">${{ number_format($item->unit_price,2) }}</td><td class="text-right">${{ number_format($item->line_total,2) }}</td></tr>
@endforeach
</tbody>
</table>
<table class="totals">
<tr><td>Subtotal</td><td class="text-right">${{ number_format($quotation->subtotal,2) }}</td></tr>
<tr><td>Discount</td><td class="text-right">-${{ number_format($quotation->discount_mode=='percent' ? ($quotation->subtotal*$quotation->discount_value/100) : $quotation->discount_value,2) }}</td></tr>
<tr><td>Tax ({{ number_format($quotation->tax_rate,2) }}%)</td><td class="text-right">${{ number_format($quotation->tax_amount,2) }}</td></tr>
<tr class="total-row"><td>Total</td><td class="text-right">${{ number_format($quotation->total,2) }} {{ $quotation->currency }}</td></tr>
</table>
@if($quotation->terms)<div style="margin-top:30px"><strong>Terms</strong><div class="muted" style="white-space:pre-wrap">{{ $quotation->terms }}</div></div>@endif
@if($quotation->notes)<div style="margin-top:12px"><strong>Notes</strong><div class="muted" style="white-space:pre-wrap">{{ $quotation->notes }}</div></div>@endif
</body>
</html>