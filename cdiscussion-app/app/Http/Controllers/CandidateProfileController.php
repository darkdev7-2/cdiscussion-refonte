<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\CandidateProfile;
use Illuminate\Support\Facades\Storage;

class CandidateProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        $profile = $user->candidateProfile ?? new CandidateProfile();

        return view('candidate.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'headline' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'website' => 'nullable|url',
            'experience_years' => 'nullable|integer',
            'cv' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $user = $request->user();

        $profileData = $request->only(['headline', 'bio', 'website', 'experience_years']);

        if ($request->hasFile('cv')) {
            $path = $request->file('cv')->store('cvs', 'public');
            $profileData['cv_path'] = $path;
        }

        $user->candidateProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $profileData
        );

        return redirect()->route('candidate.dashboard')->with('status', 'profile-updated');
    }
}
