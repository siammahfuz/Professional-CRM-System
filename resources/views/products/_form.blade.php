<div class="row g-3">
<div class="col-md-6"><label class="form-label">Name *</label><input name="name" class="form-control" value="{{ old('name',$product->name ?? '') }}" required></div>
<div class="col-md-3"><label class="form-label">SKU</label><input name="sku" class="form-control" value="{{ old('sku',$product->sku ?? '') }}"></div>
<div class="col-md-3"><label class="form-label">Category</label><select name="category_id" class="form-select"><option value="">None</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id',$product->category_id ?? '')==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label">Type</label><select name="type" class="form-select">@foreach(['product','service'] as $t)<option value="{{ $t }}" @selected(old('type',$product->type ?? 'product')==$t)>{{ ucfirst($t) }}</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label">Price *</label><input type="number" step="0.01" name="price" class="form-control" value="{{ old('price',$product->price ?? 0) }}" required></div>
<div class="col-md-2"><label class="form-label">Cost</label><input type="number" step="0.01" name="cost" class="form-control" value="{{ old('cost',$product->cost ?? '') }}"></div>
<div class="col-md-2"><label class="form-label">Tax Rate %</label><input type="number" step="0.01" name="tax_rate" class="form-control" value="{{ old('tax_rate',$product->tax_rate ?? 0) }}"></div>
<div class="col-md-2"><label class="form-label">Unit</label><input name="unit" class="form-control" value="{{ old('unit',$product->unit ?? 'unit') }}"></div>
<div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="4">{{ old('description',$product->description ?? '') }}</textarea></div>
<div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}><label class="form-check-label" for="is_active">Active</label></div></div>
</div>