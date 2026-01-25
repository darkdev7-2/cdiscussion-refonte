<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Company;
use App\Models\JobOffer;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        // Get or Create a Recruiter
        $recruiter = User::where('role', 'recruiter')->first();
        if (!$recruiter) {
            $recruiter = User::factory()->create([
                'name' => 'Recruiter Test',
                'email' => 'recruiter_test@cdiscussion.com',
                'role' => 'recruiter',
            ]);
        }

        // Create 3 Companies for this recruiter
        Company::factory(3)->create(['user_id' => $recruiter->id])->each(function ($company) {
            // Create 5 jobs per company
            JobOffer::factory(5)->create(['company_id' => $company->id]);
        });
    }
}
