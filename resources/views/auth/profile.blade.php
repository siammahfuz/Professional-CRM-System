@extends('layouts.app')
@section('title','My Profile')
@section('page-title','My Profile')
@section('breadcrumb')<li class="breadcrumb-item active">Profile</li>@endsection
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card"><div class="card-body text-center p-4">
            <img src="{{ $user->avatar_url }}" class="rounded-4 mb-3" width="96" height="96" alt="Avatar">
            <h5 class="mb-1">{{ $user->name }}</h5>
            <div class="text-muted mb-2">{{ $user->email }}</div>
            <span class="badge bg-primary-subtle text-primary border">{{ $user->roles->pluck('name')->first() ?? 'User' }}</span>
            <hr>
            <div class="text-start small">
                <div class="mb-2"><span class="text-muted">Job Title:</span> <span class="fw-medium">{{ $user->job_title ?? '—' }}</span></div>
                <div class="mb-2"><span class="text-muted">Phone:</span> <span class="fw-medium">{{ $user->phone ?? '—' }}</span></div>
                <div class="mb-2"><span class="text-muted">Department:</span> <span class="fw-medium">{{ $user->department->name ?? '—' }}</span></div>
                <div class="mb-2"><span class="text-muted">Last Login:</span> <span class="fw-medium">{{ $user->last_login_at?->format('M d, Y H:i') ?? '—' }}</span></div>
            </div>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">Profile Information</div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required></div>
                        <div class="col-md-6"><label class="form-label">Email Address</label><input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required></div>
                        <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}"></div>
                        <div class="col-md-6"><label class="form-label">Job Title</label><input type="text" name="job_title" class="form-control" value="{{ old('job_title', $user->job_title) }}"></div>
                        <div class="col-md-6"><label class="form-label">Timezone</label><input type="text" name="timezone" class="form-control" value="{{ old('timezone', $user->timezone ?? config('app.timezone')) }}"></div>
                        <div class="col-md-6"><label class="form-label">Avatar</label><input type="file" name="avatar" class="form-control" accept="image/*"></div>
                    </div>
                    <div class="mt-4"><button class="btn btn-primary">Save Profile</button></div>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Change Password</div>
            <div class="card-body">
                @if($user->must_change_password)
                    <div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-2"></i>You are using a temporary password. Please set a new password now.</div>
                @endif
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label">Current Password</label><input type="password" name="current_password" class="form-control" required></div>
                        <div class="col-md-4"><label class="form-label">New Password</label><input type="password" name="password" class="form-control" required></div>
                        <div class="col-md-4"><label class="form-label">Confirm New Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
                    </div>
                    <div class="mt-4"><button class="btn btn-primary">Update Password</button></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection