<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobOffer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function store(Request $request, JobOffer $job)
    {
        // 1. Validate
        $request->validate([
            'cover_letter' => 'nullable|string',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048', // 2MB max
            'use_profile_resume' => 'boolean',
        ]);

        // 2. Check if already applied
        if ($job->applications()->where('user_id', Auth::id())->exists()) {
            return back()->with('error', 'You have already applied to this job.');
        }

        // 3. Handle Resume
        $resumePath = null;
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
        } elseif ($request->boolean('use_profile_resume')) {
            // Logic to use profile resume would go here if we were copying it
            // For now, if no file is uploaded, we rely on the candidate profile link
            // Or we could copy the file path from CandidateProfile if desired.
            // Let's assume for this MVP the reviewer looks at the profile if no specific resume.
        }

        // 4. Create Application
        Application::create([
            'job_offer_id' => $job->id,
            'user_id' => Auth::id(),
            'cover_letter' => $request->cover_letter,
            'resume_path' => $resumePath,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Your application has been submitted successfully!');
    }
}
