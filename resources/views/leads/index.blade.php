@extends('layouts.app')
@section('title','Leads')
@section('page-title','Leads')
@section('breadcrumb')<li class="breadcrumb-item active">Leads</li>@endsection

@section('content')
<div class="page-header">
    <div>
        <h5 class="fw-bold mb-1">Lead Management</h5>
        <p class="subtitle">Track, qualify, and convert your sales leads.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#importModal"><i class="bi bi-upload me-2"></i>Import CSV</button>
        <a href="{{ route('leads.export', request()->query()) }}" class="btn btn-outline-secondary"><i class="bi bi-download me-2"></i>Export</a>
        <a href="{{ route('leads.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Add Lead</a>
    </div>
</div>

<div class="filter-bar">
    <form method="GET" action="{{ route('leads.index') }}" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label mb-1">Search</label>
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Name, email, phone, company...">
        </div>
        <div class="col-md-2">
            <label class="form-label mb-1">Status</label>
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                @foreach(['new','contacted','qualified','unqualified','converted','lost'] as $s)
                    <option value="{{ $s }}" @selected(request('status')==$s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label mb-1">Source</label>
            <select name="source_id" class="form-select">
                <option value="">All Sources</option>
                @foreach($sources as $source)
                    <option value="{{ $source->id }}" @selected(request('source_id')==$source->id)>{{ $source->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label mb-1">Assigned To</label>
            <select name="assigned_to" class="form-select">
                <option value="">All Owners</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" @selected(request('assigned_to')==$u->id)>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary flex-fill"><i class="bi bi-search me-1"></i>Filter</button>
            <a href="{{ route('leads.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Lead</th><th>Company</th><th>Source</th><th>Status</th><th>Score</th><th>Next Follow-up</th><th>Owner</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse($leads as $lead)
                    <tr>
                        <td>
                            <a href="{{ route('leads.show',$lead) }}" class="fw-semibold text-decoration-none">{{ $lead->full_name }}</a>
                            <div class="small text-muted">{{ $lead->email ?? '—' }} @if($lead->phone) <span class="text-muted">• {{ $lead->phone }}</span>@endif</div>
                        </td>
                        <td>{{ $lead->company_name ?? '—' }}</td>
                        <td>{{ $lead->source->name ?? '—' }}</td>
                        <td><span class="badge badge-status badge-{{ $lead->status }}">{{ str_replace('_',' ',$lead->status) }}</span></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height:6px;min-width:60px;"><div class="progress-bar" style="width:{{ $lead->score }}%"></div></div>
                                <span class="small text-muted">{{ $lead->score }}</span>
                            </div>
                        </td>
                        <td>{{ $lead->next_follow_up?->format('M d, Y') ?? '—' }}</td>
                        <td>{{ $lead->assignee->name ?? 'Unassigned' }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('leads.show',$lead) }}" class="btn btn-sm btn-outline-primary" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('leads.edit',$lead) }}" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('leads.destroy',$lead) }}" method="POST" id="del-lead-{{ $lead->id }}">@csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-lead-{{ $lead->id }}','{{ addslashes($lead->full_name) }}')"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8"><div class="empty-state"><i class="bi bi-funnel"></i><div class="fw-semibold">No leads found</div><div class="small">Create your first lead to get started.</div></div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($leads->hasPages())
    <div class="card-footer bg-white">{{ $leads->links() }}</div>
    @endif
</div>

<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Import Leads (CSV)</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form action="{{ route('leads.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <p class="small text-muted">CSV columns (in order): first_name, last_name, email, phone, company_name, status, score, source_name, assigned_email, next_follow_up, position, notes</p>
                    <input type="file" name="csv_file" class="form-control" accept=".csv,.txt" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection