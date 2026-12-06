<div class="row g-3">
<div class="col-md-6"><label class="form-label">Name *</label><input name="name" class="form-control" value="{{ old('name',$customer->name ?? '') }}" required></div>
<div class="col-md-3"><label class="form-label">Type</label><select name="type" class="form-select">@foreach(['business','individual'] as $t)<option value="{{ $t }}" @selected(old('type',$customer->type ?? 'business')==$t)>{{ ucfirst($t) }}</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['active','inactive','churned'] as $s)<option value="{{ $s }}" @selected(old('status',$customer->status ?? 'active')==$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email',$customer->email ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Phone</label><input name="phone" class="form-control" value="{{ old('phone',$customer->phone ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Website</label><input name="website" class="form-control" value="{{ old('website',$customer->website ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Company</label><select name="company_id" class="form-select"><option value="">None</option>@foreach($companies as $c)<option value="{{ $c->id }}" @selected(old('company_id',$customer->company_id ?? '')==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Owner</label><select name="owner_id" class="form-select"><option value="">Unassigned</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(old('owner_id',$customer->owner_id ?? '')==$u->id)>{{ $u->name }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Category</label><input name="category" class="form-control" value="{{ old('category',$customer->category ?? '') }}" placeholder="VIP, Regular, Prospect..."></div>
<div class="col-md-4"><label class="form-label">Industry</label><input name="industry" class="form-control" value="{{ old('industry',$customer->industry ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Tax Number</label><input name="tax_number" class="form-control" value="{{ old('tax_number',$customer->tax_number ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">City</label><input name="city" class="form-control" value="{{ old('city',$customer->city ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">State</label><input name="state" class="form-control" value="{{ old('state',$customer->state ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Country</label><input name="country" class="form-control" value="{{ old('country',$customer->country ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Postal Code</label><input name="postal_code" class="form-control" value="{{ old('postal_code',$customer->postal_code ?? '') }}"></div>
<div class="col-12"><label class="form-label">Address</label><input name="address" class="form-control" value="{{ old('address',$customer->address ?? '') }}"></div>
<div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="4">{{ old('notes',$customer->notes ?? '') }}</textarea></div>
</div>