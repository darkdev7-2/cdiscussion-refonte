<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\CandidateProfile;

class CandidateProfileSeeder extends Seeder
{
    public function run(): void
    {
        // Create 20 candidates with profiles
        User::factory(20)->create(['role' => 'candidate'])->each(function ($user) {
            CandidateProfile::factory()->create(['user_id' => $user->id]);
        });
    }
}
