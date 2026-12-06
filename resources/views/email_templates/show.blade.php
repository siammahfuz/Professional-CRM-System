@extends('layouts.app')
@section('title',$template->name)
@section('page-title','Email Template')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('email-templates.index') }}">Email Templates</a></li><li class="breadcrumb-item active">{{ $template->name }}</li>@endsection
@section('content')
<div class="page-header"><div><h5 class="fw-bold mb-1">{{ $template->name }}</h5><p class="subtitle">{{ $template->subject }}</p></div><a href="{{ route('email-templates.edit',$template) }}" class="btn btn-primary">Edit</a></div>
<div class="row g-4">
<div class="col-lg-6"><div class="card h-100"><div class="card-header">Template</div><div class="card-body"><div class="mb-2"><span class="text-muted">Category:</span> {{ $template->category ?? '—' }}</div><div class="mb-3"><span class="text-muted">Subject:</span> <strong>{{ $template->subject }}</strong></div><div class="fw-semibold mb-2">Body</div><pre class="bg-light p-3 rounded-3 border" style="white-space:pre-wrap;font-family:inherit">{{ $template->body }}</pre></div></div></div>
<div class="col-lg-6"><div class="card h-100"><div class="card-header">Log Email Activity</div><div class="card-body">
<form action="{{ route('email-templates.log',$template) }}" method="POST">@csrf
<div class="mb-3"><label class="form-label">To Email *</label><input type="email" name="to_email" class="form-control" required></div>
<div class="mb-3"><label class="form-label">To Name</label><input name="to_name" class="form-control"></div>
<div class="mb-3"><label class="form-label">Subject *</label><input name="subject" class="form-control" value="{{ $template->subject }}" required></div>
<div class="mb-3"><label class="form-label">Body</label><textarea name="body" class="form-control" rows="6">{{ $template->body }}</textarea></div>
<button class="btn btn-primary">Log Email</button>
</form>
<div class="small text-muted mt-3">This records the email in the activity log. Configure SMTP in <code>.env</code> to enable real sending in a future extension.</div>
</div></div></div>
</div>
<div class="card mt-4"><div class="card-header">Recent Email Logs</div><div class="card-body p-0"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>To</th><th>Subject</th><th>Status</th><th>Logged At</th><th>By</th></tr></thead><tbody>
@forelse($template->logs as $log)<tr><td>{{ $log->to_name ? $log->to_name.' <'.$log->to_email.'>' : $log->to_email }}</td><td>{{ $log->subject }}</td><td><span class="badge bg-light text-dark border">{{ $log->status }}</span></td><td>{{ $log->created_at->format('M d, Y H:i') }}</td><td>{{ $log->user->name ?? '—' }}</td></tr>
@empty<tr><td colspan="5" class="text-center text-muted py-4">No email logs yet.</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection