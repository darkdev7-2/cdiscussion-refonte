<?php

namespace App\Http\Controllers;

use App\Models\JobOffer;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class JobOfferController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $companies = $request->user()->companies()->pluck('id');
        $jobs = JobOffer::whereIn('company_id', $companies)->with('company')->latest()->get();
        return view('recruiter.jobs.index', compact('jobs'));
    }

    public function create(Request $request)
    {
        $companies = $request->user()->companies;
        if ($companies->isEmpty()) {
            return redirect()->route('recruiter.companies.create')
                ->with('warning', 'You need to create a company profile before posting a job.');
        }
        return view('recruiter.jobs.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $companies = $request->user()->companies->pluck('id')->toArray();

        $validated = $request->validate([
            'company_id' => 'required|integer|in:' . implode(',', $companies),
            'title' => 'required|string|max:255',
            'contract_type' => 'required|string|max:50',
            'location' => 'required|string|max:255',
            'salary_range' => 'nullable|string|max:100',
            'description' => 'required|string',
            'status' => 'required|in:draft,active,closed',
        ]);

        $job = new JobOffer($validated);
        $job->slug = Str::slug($validated['title']) . '-' . uniqid();
        $job->save();

        return redirect()->route('recruiter.jobs.index')->with('success', 'Job offer created.');
    }

    public function edit(JobOffer $job)
    {
        $this->authorize('update', $job);
        $companies = request()->user()->companies;
        return view('recruiter.jobs.edit', compact('job', 'companies'));
    }

    public function update(Request $request, JobOffer $job)
    {
        $this->authorize('update', $job);

        $companies = $request->user()->companies->pluck('id')->toArray();

        $validated = $request->validate([
            'company_id' => 'required|integer|in:' . implode(',', $companies),
            'title' => 'required|string|max:255',
            'contract_type' => 'required|string|max:50',
            'location' => 'required|string|max:255',
            'salary_range' => 'nullable|string|max:100',
            'description' => 'required|string',
            'status' => 'required|in:draft,active,closed',
        ]);

        $job->fill($validated);
        if ($job->isDirty('title')) {
            $job->slug = Str::slug($validated['title']) . '-' . uniqid();
        }
        $job->save();

        return redirect()->route('recruiter.jobs.index')->with('success', 'Job updated.');
    }

    public function destroy(JobOffer $job)
    {
        $this->authorize('delete', $job);
        $job->delete();
        return redirect()->route('recruiter.jobs.index')->with('success', 'Job deleted.');
    }
}
