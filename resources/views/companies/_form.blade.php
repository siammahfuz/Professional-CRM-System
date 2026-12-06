<div class="row g-3">
<div class="col-md-6"><label class="form-label">Company Name *</label><input name="name" class="form-control" value="{{ old('name',$company->name ?? '') }}" required></div>
<div class="col-md-6"><label class="form-label">Industry</label><input name="industry" class="form-control" value="{{ old('industry',$company->industry ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email',$company->email ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Phone</label><input name="phone" class="form-control" value="{{ old('phone',$company->phone ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Website</label><input name="website" class="form-control" value="{{ old('website',$company->website ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Owner</label><select name="owner_id" class="form-select"><option value="">Unassigned</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(old('owner_id',$company->owner_id ?? '')==$u->id)>{{ $u->name }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">City</label><input name="city" class="form-control" value="{{ old('city',$company->city ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">State</label><input name="state" class="form-control" value="{{ old('state',$company->state ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Country</label><input name="country" class="form-control" value="{{ old('country',$company->country ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Postal Code</label><input name="postal_code" class="form-control" value="{{ old('postal_code',$company->postal_code ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Address</label><input name="address" class="form-control" value="{{ old('address',$company->address ?? '') }}"></div>
<div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="4">{{ old('notes',$company->notes ?? '') }}</textarea></div>
</div>