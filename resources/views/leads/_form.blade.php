<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">First Name <span class="text-danger">*</span></label>
        <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $lead->first_name ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Last Name</label>
        <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $lead->last_name ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $lead->email ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $lead->phone ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Company Name</label>
        <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $lead->company_name ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Company (Linked)</label>
        <select name="company_id" class="form-select">
            <option value="">None</option>
            @foreach($companies as $company)
                <option value="{{ $company->id }}" @selected(old('company_id', $lead->company_id ?? '') == $company->id)>{{ $company->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Lead Source</label>
        <select name="lead_source_id" class="form-select">
            <option value="">Select source</option>
            @foreach($sources as $source)
                <option value="{{ $source->id }}" @selected(old('lead_source_id', $lead->lead_source_id ?? '') == $source->id)>{{ $source->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Assigned To</label>
        <select name="assigned_to" class="form-select">
            <option value="">Unassigned</option>
            @foreach($users as $u)
                <option value="{{ $u->id }}" @selected(old('assigned_to', $lead->assigned_to ?? '') == $u->id)>{{ $u->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            @foreach(['new','contacted','qualified','unqualified','converted','lost'] as $s)
                <option value="{{ $s }}" @selected(old('status', $lead->status ?? 'new') == $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Score (0-100)</label>
        <input type="number" name="score" min="0" max="100" class="form-control" value="{{ old('score', $lead->score ?? 0) }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Estimated Value</label>
        <input type="number" step="0.01" name="estimated_value" class="form-control" value="{{ old('estimated_value', $lead->estimated_value ?? '') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Next Follow-up</label>
        <input type="date" name="next_follow_up" class="form-control" value="{{ old('next_follow_up', isset($lead->next_follow_up) ? $lead->next_follow_up->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Position</label>
        <input type="text" name="position" class="form-control" value="{{ old('position', $lead->position ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Website</label>
        <input type="text" name="website" class="form-control" value="{{ old('website', $lead->website ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">City</label>
        <input type="text" name="city" class="form-control" value="{{ old('city', $lead->city ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Country</label>
        <input type="text" name="country" class="form-control" value="{{ old('country', $lead->country ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label">Address</label>
        <input type="text" name="address" class="form-control" value="{{ old('address', $lead->address ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" class="form-control" rows="4">{{ old('notes', $lead->notes ?? '') }}</textarea>
    </div>
</div>