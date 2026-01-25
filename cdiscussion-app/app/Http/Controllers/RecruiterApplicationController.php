<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecruiterApplicationController extends Controller
{
    public function index()
    {
        // Get all applications for jobs owned by the recruiter's companies
        $applications = Application::whereHas('jobOffer', function ($query) {
            $query->whereIn('company_id', Auth::user()->companies()->pluck('id'));
        })->with(['jobOffer', 'user'])->latest()->paginate(15);

        return view('recruiter.applications.index', compact('applications'));
    }

    public function show(Application $application)
    {
        // Authorization check: Ensure recruiter owns the job offer
        if (!Auth::user()->companies->contains($application->jobOffer->company_id)) {
            abort(403);
        }

        return view('recruiter.applications.show', compact('application'));
    }

    public function update(Request $request, Application $application)
    {
        if (!Auth::user()->companies->contains($application->jobOffer->company_id)) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,reviewed,rejected,hired',
        ]);

        $application->update(['status' => $request->status]);

        return back()->with('success', 'Application status updated.');
    }
}
