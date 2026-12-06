@extends('layouts.auth')
@section('title','Login')
@section('subtitle','Sign in to manage your CRM')

@section('content')
<form method="POST" action="{{ route('login.post') }}" class="mt-3">
    @csrf
    <div class="mb-3">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="you@company.com">
    </div>
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required placeholder="Enter your password">
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label small" for="remember">Remember me</label>
        </div>
        <a href="{{ route('password.request') }}" class="small text-decoration-none">Forgot password?</a>
    </div>
    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right me-2"></i>Sign In</button>
</form>
<div class="text-center mt-4 small text-muted">
    Demo: <span class="fw-semibold">admin@crm.test</span> / <span class="fw-semibold">Password@123</span>
</div>
@endsection