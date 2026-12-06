<div class="row g-3">
    <div class="col-md-4"><label class="form-label">First Name *</label><input name="first_name" class="form-control" value="{{ old('first_name',$contact->first_name ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Last Name</label><input name="last_name" class="form-control" value="{{ old('last_name',$contact->last_name ?? '') }}"></div>
    <div class="col-md-4"><label class="form-label">Designation</label><input name="designation" class="form-control" value="{{ old('designation',$contact->designation ?? '') }}"></div>
    <div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email',$contact->email ?? '') }}"></div>
    <div class="col-md-4"><label class="form-label">Phone</label><input name="phone" class="form-control" value="{{ old('phone',$contact->phone ?? '') }}"></div>
    <div class="col-md-4"><label class="form-label">Mobile</label><input name="mobile" class="form-control" value="{{ old('mobile',$contact->mobile ?? '') }}"></div>
    <div class="col-md-4"><label class="form-label">Company</label><select name="company_id" class="form-select"><option value="">None</option>@foreach($companies as $c)<option value="{{ $c->id }}" @selected(old('company_id',$contact->company_id ?? '')==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="col-md-4"><label class="form-label">Customer</label><select name="customer_id" class="form-select"><option value="">None</option>@foreach($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id',$contact->customer_id ?? '')==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="col-md-4"><label class="form-label">Owner</label><select name="owner_id" class="form-select"><option value="">Unassigned</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(old('owner_id',$contact->owner_id ?? '')==$u->id)>{{ $u->name }}</option>@endforeach</select></div>
    <div class="col-md-4"><label class="form-label">Birthday</label><input type="date" name="birthday" class="form-control" value="{{ old('birthday', isset($contact->birthday) ? $contact->birthday->format('Y-m-d') : '') }}"></div>
    <div class="col-md-4"><label class="form-label">City</label><input name="city" class="form-control" value="{{ old('city',$contact->city ?? '') }}"></div>
    <div class="col-md-4"><label class="form-label">Country</label><input name="country" class="form-control" value="{{ old('country',$contact->country ?? '') }}"></div>
    <div class="col-12"><label class="form-label">Address</label><input name="address" class="form-control" value="{{ old('address',$contact->address ?? '') }}"></div>
    <div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="4">{{ old('notes',$contact->notes ?? '') }}</textarea></div>
</div>