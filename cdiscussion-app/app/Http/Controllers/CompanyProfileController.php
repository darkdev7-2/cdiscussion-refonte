<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    public function show($slug)
    {
        $company = Company::where('slug', $slug)->firstOrFail();
        $jobs = $company->jobOffers()
            ->where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->latest()
            ->get();

        return view('companies.show', compact('company', 'jobs'));
    }
}
