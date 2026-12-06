@php $q = $quotation ?? null; @endphp
<div class="row g-3">
<div class="col-md-4"><label class="form-label">Customer</label><select name="customer_id" class="form-select"><option value="">Select customer</option>@foreach($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id',$q->customer_id ?? '')==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Deal</label><select name="deal_id" class="form-select"><option value="">None</option>@foreach($deals as $d)<option value="{{ $d->id }}" @selected(old('deal_id',$q->deal_id ?? '')==$d->id)>{{ $d->title }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['draft','sent','accepted','rejected','expired'] as $s)<option value="{{ $s }}" @selected(old('status',$q->status ?? 'draft')==$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Subject</label><input name="subject" class="form-control" value="{{ old('subject',$q->subject ?? '') }}"></div>
<div class="col-md-2"><label class="form-label">Issue Date *</label><input type="date" name="issue_date" class="form-control" value="{{ old('issue_date', isset($q->issue_date)?$q->issue_date->format('Y-m-d'):date('Y-m-d')) }}" required></div>
<div class="col-md-2"><label class="form-label">Valid Until</label><input type="date" name="valid_until" class="form-control" value="{{ old('valid_until', isset($q->valid_until)?$q->valid_until->format('Y-m-d'):'') }}"></div>
<div class="col-md-2"><label class="form-label">Currency</label><input name="currency" class="form-control" value="{{ old('currency',$q->currency ?? 'USD') }}"></div>
</div>

<hr class="my-4">
<h6 class="fw-bold mb-3">Line Items</h6>
<div class="table-responsive">
<table class="table table-bordered align-middle" id="itemsTable">
<thead class="table-light"><tr><th style="min-width:180px">Product</th><th style="min-width:220px">Description *</th><th style="width:110px">Qty *</th><th style="width:140px">Unit Price *</th><th style="width:120px">Line Total</th><th style="width:60px"></th></tr></thead>
<tbody id="itemsBody">
@php $items = old('items', isset($q) ? $q->items->map(fn($i)=>$i->toArray())->toArray() : [['product_id'=>'','description'=>'','quantity'=>1,'unit_price'=>0]]); @endphp
@foreach($items as $idx => $item)
<tr>
<td><select name="items[{{ $idx }}][product_id]" class="form-select product-select"><option value="">Custom</option>@foreach($products as $p)<option value="{{ $p->id }}" data-price="{{ $p->price }}" data-name="{{ e($p->name) }}" @selected(($item['product_id'] ?? '')==$p->id)>{{ $p->name }}</option>@endforeach</select></td>
<td><input name="items[{{ $idx }}][description]" class="form-control item-desc" value="{{ $item['description'] ?? '' }}" required></td>
<td><input type="number" step="0.01" min="0.01" name="items[{{ $idx }}][quantity]" class="form-control item-qty" value="{{ $item['quantity'] ?? 1 }}" required></td>
<td><input type="number" step="0.01" min="0" name="items[{{ $idx }}][unit_price]" class="form-control item-price" value="{{ $item['unit_price'] ?? 0 }}" required></td>
<td><input type="text" class="form-control item-total" value="0.00" readonly></td>
<td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-x"></i></button></td>
</tr>
@endforeach
</tbody>
</table>
</div>
<button type="button" class="btn btn-outline-primary btn-sm" id="addItem"><i class="bi bi-plus-lg me-1"></i>Add Item</button>

<div class="row justify-content-end mt-4">
<div class="col-md-5">
<div class="border rounded-3 p-3 bg-light">
<div class="row g-2 align-items-center mb-2"><div class="col-6">Discount Mode</div><div class="col-6"><select name="discount_mode" id="discount_mode" class="form-select form-select-sm"><option value="fixed" @selected(old('discount_mode',$q->discount_mode ?? 'fixed')=='fixed')>Fixed</option><option value="percent" @selected(old('discount_mode',$q->discount_mode ?? 'fixed')=='percent')>Percent</option></select></div></div>
<div class="row g-2 align-items-center mb-2"><div class="col-6">Discount Value</div><div class="col-6"><input type="number" step="0.01" min="0" name="discount_value" id="discount_value" class="form-control form-control-sm" value="{{ old('discount_value',$q->discount_value ?? 0) }}"></div></div>
<div class="row g-2 align-items-center mb-2"><div class="col-6">Tax Rate (%)</div><div class="col-6"><input type="number" step="0.01" min="0" name="tax_rate" id="tax_rate" class="form-control form-control-sm" value="{{ old('tax_rate',$q->tax_rate ?? 0) }}"></div></div>
<hr class="my-2">
<div class="d-flex justify-content-between"><span>Subtotal</span><strong id="subtotalText">$0.00</strong></div>
<div class="d-flex justify-content-between"><span>Tax</span><strong id="taxText">$0.00</strong></div>
<div class="d-flex justify-content-between fs-5 mt-2"><span>Total</span><strong id="totalText">$0.00</strong></div>
</div>
</div>
</div>

<div class="row g-3 mt-2">
<div class="col-md-6"><label class="form-label">Terms</label><textarea name="terms" class="form-control" rows="3">{{ old('terms',$q->terms ?? 'Payment due within 14 days.') }}</textarea></div>
<div class="col-md-6"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="3">{{ old('notes',$q->notes ?? '') }}</textarea></div>
</div>

@push('scripts')
<script>
function recalc(){
    let subtotal=0;
    document.querySelectorAll('#itemsBody tr').forEach(row=>{
        const qty=parseFloat(row.querySelector('.item-qty').value||0);
        const price=parseFloat(row.querySelector('.item-price').value||0);
        const total=qty*price;
        row.querySelector('.item-total').value=total.toFixed(2);
        subtotal+=total;
    });
    const mode=document.getElementById('discount_mode').value;
    let discount=parseFloat(document.getElementById('discount_value').value||0);
    if(mode==='percent') discount = subtotal * (discount/100);
    discount=Math.min(discount, subtotal);
    const taxable=Math.max(0, subtotal-discount);
    const taxRate=parseFloat(document.getElementById('tax_rate').value||0);
    const tax=taxable*(taxRate/100);
    const total=taxable+tax;
    document.getElementById('subtotalText').textContent='$'+subtotal.toFixed(2);
    document.getElementById('taxText').textContent='$'+tax.toFixed(2);
    document.getElementById('totalText').textContent='$'+total.toFixed(2);
}
function bindRow(row){
    row.querySelectorAll('.item-qty,.item-price').forEach(i=>i.addEventListener('input',recalc));
    row.querySelector('.product-select').addEventListener('change',function(){
        const opt=this.options[this.selectedIndex];
        if(opt.dataset.price){ row.querySelector('.item-price').value=opt.dataset.price; }
        if(opt.dataset.name && !row.querySelector('.item-desc').value){ row.querySelector('.item-desc').value=opt.dataset.name; }
        recalc();
    });
    row.querySelector('.remove-row').addEventListener('click',function(){
        if(document.querySelectorAll('#itemsBody tr').length>1){ row.remove(); recalc(); }
    });
}
document.querySelectorAll('#itemsBody tr').forEach(bindRow);
document.getElementById('addItem').addEventListener('click',function(){
    const idx=document.querySelectorAll('#itemsBody tr').length;
    const tpl=`<tr>
<td><select name="items[${idx}][product_id]" class="form-select product-select"><option value="">Custom</option>@foreach($products as $p)<option value="{{ $p->id }}" data-price="{{ $p->price }}" data-name="{{ e($p->name) }}">{{ $p->name }}</option>@endforeach</select></td>
<td><input name="items[${idx}][description]" class="form-control item-desc" required></td>
<td><input type="number" step="0.01" min="0.01" name="items[${idx}][quantity]" class="form-control item-qty" value="1" required></td>
<td><input type="number" step="0.01" min="0" name="items[${idx}][unit_price]" class="form-control item-price" value="0" required></td>
<td><input type="text" class="form-control item-total" value="0.00" readonly></td>
<td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-x"></i></button></td></tr>`;
    document.getElementById('itemsBody').insertAdjacentHTML('beforeend', tpl);
    bindRow(document.querySelector('#itemsBody tr:last-child'));
});
['discount_mode','discount_value','tax_rate'].forEach(id=>document.getElementById(id).addEventListener('input',recalc));
recalc();
</script>
@endpush