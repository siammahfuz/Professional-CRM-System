<div class="row g-3">
<div class="col-md-8"><label class="form-label">Title *</label><input name="title" class="form-control" value="{{ old('title',$task->title ?? '') }}" required></div>
<div class="col-md-4"><label class="form-label">Assigned To</label><select name="assigned_to" class="form-select"><option value="">Unassigned</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(old('assigned_to',$task->assigned_to ?? auth()->id())==$u->id)>{{ $u->name }}</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label">Priority</label><select name="priority" class="form-select">@foreach(['low','medium','high','urgent'] as $p)<option value="{{ $p }}" @selected(old('priority',$task->priority ?? 'medium')==$p)>{{ ucfirst($p) }}</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['pending','in_progress','completed','cancelled'] as $s)<option value="{{ $s }}" @selected(old('status',$task->status ?? 'pending')==$s)>{{ ucwords(str_replace('_',' ',$s)) }}</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label">Due Date</label><input type="date" name="due_date" class="form-control" value="{{ old('due_date', isset($task->due_date)?$task->due_date->format('Y-m-d'):'') }}"></div>
<div class="col-md-3"><label class="form-label">Reminder At</label><input type="datetime-local" name="reminder_at" class="form-control" value="{{ old('reminder_at', isset($task->reminder_at)?$task->reminder_at->format('Y-m-d\TH:i'):'') }}"></div>
<div class="col-md-6"><label class="form-label">Related Type</label>
<select name="related_type" class="form-select" id="related_type">
<option value="">None</option>
<option value="App\Models\Lead" @selected(old('related_type',$task->related_type ?? $relatedType ?? '')=='App\Models\Lead')>Lead</option>
<option value="App\Models\Deal" @selected(old('related_type',$task->related_type ?? $relatedType ?? '')=='App\Models\Deal')>Deal</option>
<option value="App\Models\Customer" @selected(old('related_type',$task->related_type ?? $relatedType ?? '')=='App\Models\Customer')>Customer</option>
<option value="App\Models\Ticket" @selected(old('related_type',$task->related_type ?? $relatedType ?? '')=='App\Models\Ticket')>Ticket</option>
</select></div>
<div class="col-md-6"><label class="form-label">Related Record ID</label><input type="number" name="related_id" class="form-control" value="{{ old('related_id',$task->related_id ?? $relatedId ?? '') }}" placeholder="Enter related record ID"></div>
<div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="4">{{ old('description',$task->description ?? '') }}</textarea></div>
</div>
<div class="small text-muted mt-2">Tip: when opening from a lead/deal page, relation fields are prefilled.</div>