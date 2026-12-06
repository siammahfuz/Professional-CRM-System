<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Company;
use App\Models\Customer;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct(){
        $this->middleware('permission:view contacts')->only(['index','show']);
        $this->middleware('permission:create contacts')->only(['create','store']);
        $this->middleware('permission:edit contacts')->only(['edit','update']);
        $this->middleware('permission:delete contacts')->only(['destroy']);
    }
    public function index(Request $request)
    {
        $query = Contact::with(['company','customer','owner'])->latest();
        $u = auth()->user();
        if ($u->hasRole('Sales Representative')) { $query->where('owner_id', $u->id); }
        if ($s = $request->search) {
            $query->where(function($q) use ($s){
                $q->where('first_name','like',"%$s%")->orWhere('last_name','like',"%$s%")
                  ->orWhere('email','like',"%$s%")->orWhere('phone','like',"%$s%");
            });
        }
        if ($request->filled('company_id')) $query->where('company_id',$request->company_id);
        $contacts = $query->paginate(15)->withQueryString();
        $companies = Company::orderBy('name')->get();
        return view('contacts.index', compact('contacts','companies'));
    }

    public function create() { return view('contacts.create', $this->formData()); }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $contact = Contact::create($data);
        $this->audit('created',$contact,"Created contact: {$contact->full_name}");
        return redirect()->route('contacts.show',$contact)->with('success','Contact created.');
    }

    public function show(Contact $contact)
    {
        $contact->load(['company','customer','owner','activities.user','notes.user','deals.stage']);
        return view('contacts.show', compact('contact'));
    }

    public function edit(Contact $contact) { return view('contacts.edit', array_merge($this->formData(), ['contact'=>$contact])); }

    public function update(Request $request, Contact $contact)
    {
        $old = $contact->toArray();
        $contact->update($this->validateData($request));
        $this->audit('updated',$contact,"Updated contact: {$contact->full_name}", $old, $contact->toArray());
        return redirect()->route('contacts.show',$contact)->with('success','Contact updated.');
    }

    public function destroy(Contact $contact)
    {
        $name = $contact->full_name;
        $this->audit('deleted',$contact,"Deleted contact: {$name}");
        $contact->delete();
        return redirect()->route('contacts.index')->with('success','Contact deleted.');
    }

    private function formData(): array
    {
        return [
            'companies' => Company::orderBy('name')->get(),
            'customers' => Customer::orderBy('name')->get(),
            'users' => User::active()->orderBy('name')->get(),
        ];
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'first_name'=>'required|string|max:100',
            'last_name'=>'nullable|string|max:100',
            'email'=>'nullable|email|max:191',
            'phone'=>'nullable|string|max:50',
            'mobile'=>'nullable|string|max:50',
            'designation'=>'nullable|string|max:100',
            'company_id'=>'nullable|exists:companies,id',
            'customer_id'=>'nullable|exists:customers,id',
            'owner_id'=>'nullable|exists:users,id',
            'address'=>'nullable|string|max:255',
            'city'=>'nullable|string|max:100',
            'country'=>'nullable|string|max:100',
            'birthday'=>'nullable|date',
            'notes'=>'nullable|string',
        ]);
    }

    private function audit($action,$model,$desc,$old=null,$new=null){
        AuditLog::create(['user_id'=>auth()->id(),'action'=>$action,'auditable_type'=>get_class($model),'auditable_id'=>$model->id,'description'=>$desc,'old_values'=>$old,'new_values'=>$new,'ip_address'=>request()->ip(),'user_agent'=>substr((string)request()->userAgent(),0,1000)]);
    }
}