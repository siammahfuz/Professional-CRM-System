<div class="row g-3">
<div class="col-md-6"><label class="form-label">Name *</label><input name="name" class="form-control" value="{{ old('name',$source->name ?? '') }}" required></div>
<div class="col-md-4"><label class="form-label">Description</label><input name="description" class="form-control" value="{{ old('description',$source->description ?? '') }}"></div>
<div class="col-md-2 d-flex align-items-end"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $source->is_active ?? true) ? 'checked' : '' }}><label class="form-check-label" for="is_active">Active</label></div></div>
</div>