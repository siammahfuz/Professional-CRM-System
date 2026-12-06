<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\User;
use App\Models\Company;
use App\Models\Customer;
use App\Models\Contact;
use App\Models\AuditLog;
use App\Notifications\SimpleNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $query = Lead::with(['source','assignee','company'])->latest();
        $u = auth()->user();
        if ($u->hasRole('Sales Representative')) { $query->where(function($w) use($u){ $w->where('assigned_to',$u->id)->orWhere('created_by',$u->id); }); }

        if ($search = $request->get('search')) {
            $query->where(function($q) use ($search) {
                $q->where('first_name','like',"%{$search}%")
                  ->orWhere('last_name','like',"%{$search}%")
                  ->orWhere('email','like',"%{$search}%")
                  ->orWhere('phone','like',"%{$search}%")
                  ->orWhere('company_name','like',"%{$search}%");
            });
        }
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('source_id')) $query->where('lead_source_id', $request->source_id);
        if ($request->filled('assigned_to')) $query->where('assigned_to', $request->assigned_to);
        if ($request->filled('date_from')) $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->filled('date_to')) $query->whereDate('created_at', '<=', $request->date_to);

        $leads = $query->paginate(15)->withQueryString();
        $sources = LeadSource::where('is_active',true)->orderBy('name')->get();
        $users = User::active()->orderBy('name')->get();
        return view('leads.index', compact('leads','sources','users'));
    }

    public function create()
    {
        return view('leads.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $this->validateLead($request);
        $data['created_by'] = auth()->id();
        $lead = Lead::create($data);
        $this->audit('created', $lead, "Created lead: {$lead->full_name}");
        $this->notifyAssignee($lead);
        return redirect()->route('leads.show', $lead)->with('success', 'Lead created successfully.');
    }

    public function show(Lead $lead)
    {
        $this->authorizeOwner($lead);
        $lead->load(['source','assignee','creator','company','activities.user','tasks.assignee','notes.user']);
        $sources = LeadSource::where('is_active',true)->orderBy('name')->get();
        $users = User::active()->orderBy('name')->get();
        return view('leads.show', compact('lead','sources','users'));
    }

    public function edit(Lead $lead)
    {
        $this->authorizeOwner($lead);
        return view('leads.edit', array_merge($this->formData(), ['lead' => $lead]));
    }

    public function update(Request $request, Lead $lead)
    {
        $this->authorizeOwner($lead);
        $old = $lead->toArray();
        $data = $this->validateLead($request);
        $lead->update($data);
        $this->audit('updated', $lead, "Updated lead: {$lead->full_name}", $old, $lead->toArray());
        if(($old['assigned_to'] ?? null) != $lead->assigned_to) $this->notifyAssignee($lead);
        return redirect()->route('leads.show', $lead)->with('success', 'Lead updated successfully.');
    }

    public function destroy(Lead $lead)
    {
        $this->authorizeOwner($lead);
        $name = $lead->full_name;
        $this->audit('deleted', $lead, "Deleted lead: {$name}");
        $lead->delete();
        return redirect()->route('leads.index')->with('success', 'Lead deleted.');
    }

    public function export(Request $request): StreamedResponse
    {
        $filename = 'leads_export_' . now()->format('Ymd_His') . '.csv';
        $query = Lead::with(['source','assignee'])->latest();
        if ($request->filled('status')) $query->where('status', $request->status);
        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID','First Name','Last Name','Email','Phone','Company','Source','Status','Score','Assigned To','Next Follow Up','Created At']);
            $query->chunk(200, function ($leads) use ($out) {
                foreach ($leads as $l) {
                    fputcsv($out, [$l->id,$l->first_name,$l->last_name,$l->email,$l->phone,$l->company_name,$l->source->name ?? '',$l->status,$l->score,$l->assignee->name ?? '',$l->next_follow_up,$l->created_at]);
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function import(Request $request)
    {
        $request->validate(['csv_file' => 'required|file|mimes:csv,txt|max:5120']);
        $file = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle);
        $count = 0;
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 2) continue;
            $row = array_pad($row, 12, null);
            [$first,$last,$email,$phone,$company,$status,$score,$sourceName,$assignedEmail,$nextFollowUp,$position,$notes] = $row;
            if (!trim((string)$first)) continue;
            $source = $sourceName ? LeadSource::firstOrCreate(['name' => trim($sourceName)]) : null;
            $assignee = $assignedEmail ? User::where('email', trim($assignedEmail))->first() : null;
            Lead::create([
                'first_name' => trim($first),
                'last_name' => trim((string)$last) ?: null,
                'email' => trim((string)$email) ?: null,
                'phone' => trim((string)$phone) ?: null,
                'company_name' => trim((string)$company) ?: null,
                'status' => in_array(trim((string)$status), ['new','contacted','qualified','unqualified','converted','lost']) ? trim($status) : 'new',
                'score' => is_numeric($score) ? min(100,max(0,(int)$score)) : 0,
                'lead_source_id' => $source?->id,
                'assigned_to' => $assignee?->id,
                'created_by' => auth()->id(),
                'next_follow_up' => $nextFollowUp ? date('Y-m-d', strtotime($nextFollowUp)) : null,
                'position' => trim((string)$position) ?: null,
                'notes' => trim((string)$notes) ?: null,
            ]);
            $count++;
        }
        fclose($handle);
        return back()->with('success', "Imported {$count} leads.");
    }

    public function convert(Lead $lead)
    {
        if ($lead->status === 'converted' && $lead->converted_customer_id) {
            return back()->with('error', 'Lead is already converted.');
        }
        DB::transaction(function () use ($lead) {
            $customer = Customer::create([
                'name' => $lead->company_name ?: $lead->full_name,
                'type' => $lead->company_name ? 'business' : 'individual',
                'email' => $lead->email,
                'phone' => $lead->phone,
                'company_id' => $lead->company_id,
                'owner_id' => $lead->assigned_to ?: auth()->id(),
                'status' => 'active',
                'address' => $lead->address,
                'city' => $lead->city,
                'country' => $lead->country,
                'notes' => $lead->notes,
            ]);
            $contact = Contact::create([
                'first_name' => $lead->first_name,
                'last_name' => $lead->last_name,
                'email' => $lead->email,
                'phone' => $lead->phone,
                'designation' => $lead->position,
                'company_id' => $lead->company_id,
                'customer_id' => $customer->id,
                'owner_id' => $lead->assigned_to ?: auth()->id(),
                'address' => $lead->address,
                'city' => $lead->city,
                'country' => $lead->country,
            ]);
            $lead->update([
                'status' => 'converted',
                'converted_at' => now(),
                'converted_customer_id' => $customer->id,
            ]);
            $this->audit('converted', $lead, "Converted lead {$lead->full_name} to customer {$customer->name}");
        });
        return redirect()->route('leads.show', $lead)->with('success', 'Lead converted to customer and contact successfully.');
    }

    private function formData(): array
    {
        return [
            'sources' => LeadSource::where('is_active',true)->orderBy('name')->get(),
            'users' => User::active()->orderBy('name')->get(),
            'companies' => Company::orderBy('name')->get(),
        ];
    }

    private function validateLead(Request $request): array
    {
        return $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:191',
            'phone' => 'nullable|string|max:50',
            'company_name' => 'nullable|string|max:191',
            'company_id' => 'nullable|exists:companies,id',
            'lead_source_id' => 'nullable|exists:lead_sources,id',
            'assigned_to' => 'nullable|exists:users,id',
            'status' => 'required|in:new,contacted,qualified,unqualified,converted,lost',
            'score' => 'nullable|integer|min:0|max:100',
            'estimated_value' => 'nullable|numeric|min:0',
            'next_follow_up' => 'nullable|date',
            'position' => 'nullable|string|max:100',
            'website' => 'nullable|string|max:191',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);
    }

    private function audit(string $action, $model, string $description, $old = null, $new = null): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'auditable_type' => get_class($model),
            'auditable_id' => $model->id,
            'description' => $description,
            'old_values' => $old,
            'new_values' => $new,
            'ip_address' => request()->ip(),
            'user_agent' => substr((string)request()->userAgent(), 0, 1000),
        ]);
    }

    private function notifyAssignee(Lead $lead): void
    {
        if(!$lead->assigned_to || $lead->assigned_to == auth()->id()) return;
        $user = User::find($lead->assigned_to);
        if($user) $user->notify(new SimpleNotification(['title'=>'Lead assigned','message'=>"Lead {$lead->full_name} was assigned to you.",'type'=>'lead','url'=>route('leads.show',$lead)]));
    }

    private function authorizeOwner(Lead $lead): void
    {
        $u = auth()->user();
        if ($u->hasRole('Sales Representative') && $lead->assigned_to != $u->id && $lead->created_by != $u->id) {
            abort(403, 'You are not authorized to access this lead.');
        }
    }
}