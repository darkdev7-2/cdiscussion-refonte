<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\CandidateProfile;

class RecruiterSearchController extends Controller
{
    public function index(Request $request)
    {
        $query = CandidateProfile::with('user');

        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('headline', 'like', "%{$search}%")
                    ->orWhere('bio', 'like', "%{$search}%")
                    ->orWhere('skills', 'like', "%{$search}%");
            });
        }

        $profiles = $query->paginate(12);

        return view('recruiter.search', compact('profiles'));
    }
}
