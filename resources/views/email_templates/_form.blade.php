<div class="row g-3">
<div class="col-md-6"><label class="form-label">Template Name *</label><input name="name" class="form-control" value="{{ old('name',$template->name ?? '') }}" required></div>
<div class="col-md-3"><label class="form-label">Category</label><input name="category" class="form-control" value="{{ old('category',$template->category ?? '') }}" placeholder="lead, invoice, ticket..."></div>
<div class="col-md-3 d-flex align-items-end"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $template->is_active ?? true) ? 'checked' : '' }}><label class="form-check-label" for="is_active">Active</label></div></div>
<div class="col-12"><label class="form-label">Subject *</label><input name="subject" class="form-control" value="{{ old('subject',$template->subject ?? '') }}" required></div>
<div class="col-12"><label class="form-label">Body *</label><textarea name="body" class="form-control" rows="10" required>{{ old('body',$template->body ?? '') }}</textarea><div class="form-text">You can use placeholders like {{name}}, {{company_name}}, {{invoice_number}}.</div></div>
</div>