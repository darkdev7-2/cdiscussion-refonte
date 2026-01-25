<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\JobOffer;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'recruiters' => User::where('role', 'recruiter')->count(),
            'active_jobs' => JobOffer::where('status', 'active')->count(),
        ];
        return view('admin.dashboard', compact('stats'));
    }

    public function jobs()
    {
        $jobs = JobOffer::with('company')->latest()->paginate(20);
        return view('admin.jobs', compact('jobs'));
    }

    public function deleteJob(JobOffer $job)
    {
        $job->delete();
        return redirect()->back()->with('success', 'Job offer deleted by admin.');
    }
}