<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@cdiscussion.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Recruiter User',
            'email' => 'recruiter@cdiscussion.com',
            'password' => bcrypt('password'),
            'role' => 'recruiter',
        ]);

        User::factory()->create([
            'name' => 'Candidate User',
            'email' => 'candidate@cdiscussion.com',
            'password' => bcrypt('password'),
            'role' => 'candidate',
        ]);

        $this->call([
            CandidateProfileSeeder::class,
            JobSeeder::class,
        ]);
    }
}
