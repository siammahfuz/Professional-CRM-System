<?php
namespace App\Http\Controllers;
use App\Models\AuditLog; use Illuminate\Http\Request;
class AuditLogController extends Controller {
    public function index(Request $r){ $q=AuditLog::with('user')->latest(); if($r->filled('action')) $q->where('action',$r->action); if($r->filled('user_id')) $q->where('user_id',$r->user_id); if($s=$r->search) $q->where('description','like',"%$s%"); $logs=$q->paginate(20)->withQueryString(); $users=\App\Models\User::orderBy('name')->get(); return view('audit_logs.index', compact('logs','users')); }
}