@extends('layouts.auth')
@section('title','Forgot Password')
@section('subtitle','We will email you a password reset link')

@section('content')
<form method="POST" action="{{ route('password.email') }}" class="mt-3">
    @csrf
    <div class="mb-4">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
    </div>
    <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
    <div class="text-center mt-3"><a href="{{ route('login') }}" class="small text-decoration-none">Back to login</a></div>
</form>
@endsection