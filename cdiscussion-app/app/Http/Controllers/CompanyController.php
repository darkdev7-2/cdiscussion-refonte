<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $companies = $request->user()->companies()->latest()->get();
        return view('recruiter.companies.index', compact('companies'));
    }

    public function create()
    {
        return view('recruiter.companies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'website' => 'nullable|url',
            'description' => 'nullable|string',
            'location' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
        ]);

        $company = new Company($validated);
        $company->user_id = $request->user()->id;
        $company->slug = Str::slug($validated['name']);

        if ($request->hasFile('logo')) {
            $company->logo = $request->file('logo')->store('logos', 'public');
        }

        $company->save();

        return redirect()->route('recruiter.companies.index')->with('success', 'Company created successfully.');
    }

    public function edit(Company $company)
    {
        $this->authorize('update', $company);
        return view('recruiter.companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $this->authorize('update', $company);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'website' => 'nullable|url',
            'description' => 'nullable|string',
            'location' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
        ]);

        $company->fill($validated);
        if ($company->isDirty('name')) {
            $company->slug = Str::slug($validated['name']);
        }

        if ($request->hasFile('logo')) {
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }
            $company->logo = $request->file('logo')->store('logos', 'public');
        }

        $company->save();

        return redirect()->route('recruiter.companies.index')->with('success', 'Company updated successfully.');
    }

    public function destroy(Company $company)
    {
        $this->authorize('delete', $company);

        if ($company->logo) {
            Storage::disk('public')->delete($company->logo);
        }

        $company->delete();

        return redirect()->route('recruiter.companies.index')->with('success', 'Company deleted.');
    }
}
