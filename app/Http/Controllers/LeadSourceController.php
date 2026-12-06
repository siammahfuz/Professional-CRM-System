<?php

namespace App\Http\Controllers;

use App\Models\LeadSource;
use Illuminate\Http\Request;

class LeadSourceController extends Controller
{
    public function index()
    {
        $sources = LeadSource::withCount('leads')->latest()->paginate(15);
        return view('lead_sources.index', compact('sources'));
    }

    public function create()
    {
        return view('lead_sources.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191|unique:lead_sources,name',
            'description' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        LeadSource::create($data);
        return redirect()->route('lead-sources.index')->with('success', 'Lead source created.');
    }

    public function edit(LeadSource $lead_source)
    {
        return view('lead_sources.edit', ['source' => $lead_source]);
    }

    public function update(Request $request, LeadSource $lead_source)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191|unique:lead_sources,name,' . $lead_source->id,
            'description' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $lead_source->update($data);
        return redirect()->route('lead-sources.index')->with('success', 'Lead source updated.');
    }

    public function destroy(LeadSource $lead_source)
    {
        $lead_source->delete();
        return redirect()->route('lead-sources.index')->with('success', 'Lead source deleted.');
    }
}