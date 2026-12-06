<div class="row g-3">
<div class="col-md-5"><label class="form-label">Name *</label><input name="name" class="form-control" value="{{ old('name',$stage->name ?? '') }}" required></div>
<div class="col-md-2"><label class="form-label">Position *</label><input type="number" name="position" min="0" class="form-control" value="{{ old('position',$stage->position ?? 0) }}" required></div>
<div class="col-md-2"><label class="form-label">Probability % *</label><input type="number" name="probability" min="0" max="100" class="form-control" value="{{ old('probability',$stage->probability ?? 0) }}" required></div>
<div class="col-md-3"><label class="form-label">Color</label><input type="color" name="color" class="form-control form-control-color w-100" value="{{ old('color',$stage->color ?? '#0d6efd') }}"></div>
<div class="col-md-12 d-flex gap-4">
<div class="form-check"><input class="form-check-input" type="checkbox" name="is_won" value="1" id="is_won" {{ old('is_won', $stage->is_won ?? false) ? 'checked' : '' }}><label class="form-check-label" for="is_won">Won stage</label></div>
<div class="form-check"><input class="form-check-input" type="checkbox" name="is_lost" value="1" id="is_lost" {{ old('is_lost', $stage->is_lost ?? false) ? 'checked' : '' }}><label class="form-check-label" for="is_lost">Lost stage</label></div>
<div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $stage->is_active ?? true) ? 'checked' : '' }}><label class="form-check-label" for="is_active">Active</label></div>
</div>
</div>