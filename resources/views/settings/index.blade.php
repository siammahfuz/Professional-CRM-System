@extends('layouts.app')
@section('title','Settings')
@section('page-title','Settings')
@section('breadcrumb')<li class="breadcrumb-item active">Settings</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">Application Settings</h5><p class="subtitle">Configure company details and system defaults.</p></div></div>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('settings.update') }}">@csrf
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Company Name</label><input name="company_name" class="form-control" value="{{ old('company_name',$settings['company_name'] ?? config('app.name')) }}"></div>
<div class="col-md-6"><label class="form-label">Company Email</label><input type="email" name="company_email" class="form-control" value="{{ old('company_email',$settings['company_email'] ?? '') }}"></div>
<div class="col-md-6"><label class="form-label">Company Phone</label><input name="company_phone" class="form-control" value="{{ old('company_phone',$settings['company_phone'] ?? '') }}"></div>
<div class="col-md-6"><label class="form-label">Company Address</label><input name="company_address" class="form-control" value="{{ old('company_address',$settings['company_address'] ?? '') }}"></div>
<div class="col-md-3"><label class="form-label">Currency</label><input name="currency" class="form-control" value="{{ old('currency',$settings['currency'] ?? 'USD') }}"></div>
<div class="col-md-3"><label class="form-label">Currency Symbol</label><input name="currency_symbol" class="form-control" value="{{ old('currency_symbol',$settings['currency_symbol'] ?? '$') }}"></div>
<div class="col-md-3"><label class="form-label">Timezone</label><input name="timezone" class="form-control" value="{{ old('timezone',$settings['timezone'] ?? config('app.timezone')) }}"></div>
<div class="col-md-3"><label class="form-label">Date Format</label><input name="date_format" class="form-control" value="{{ old('date_format',$settings['date_format'] ?? 'Y-m-d') }}"></div>
<div class="col-md-3"><label class="form-label">Default Tax Rate (%)</label><input type="number" step="0.01" name="tax_rate" class="form-control" value="{{ old('tax_rate',$settings['tax_rate'] ?? 0) }}"></div>
<div class="col-md-4"><label class="form-label">Mail From Name</label><input name="mail_from_name" class="form-control" value="{{ old('mail_from_name',$settings['mail_from_name'] ?? '') }}"></div>
<div class="col-md-5"><label class="form-label">Mail From Address</label><input type="email" name="mail_from_address" class="form-control" value="{{ old('mail_from_address',$settings['mail_from_address'] ?? '') }}"></div>
</div>
<div class="mt-4"><button class="btn btn-primary">Save Settings</button></div>
</form>
</div></div>
<div class="alert alert-warning mt-4 mb-0"><i class="bi bi-exclamation-triangle me-2"></i>SMTP credentials should be configured in <code>.env</code> (not stored in plain settings) for real email sending.</div>
@endsection