<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RecruiterController extends Controller
{
    public function index()
    {
        $companiesCount = \Illuminate\Support\Facades\Auth::user()->companies()->count();
        $jobsCount = \App\Models\JobOffer::whereIn('company_id', \Illuminate\Support\Facades\Auth::user()->companies()->pluck('id'))->count();

        $latestApplications = \App\Models\Application::whereIn(
            'job_offer_id',
            \App\Models\JobOffer::whereIn('company_id', \Illuminate\Support\Facades\Auth::user()->companies()->pluck('id'))->pluck('id')
        )->with(['jobOffer', 'user'])->latest()->take(5)->get();

        return view('recruiter.dashboard', compact('companiesCount', 'jobsCount', 'latestApplications'));
    }
}
