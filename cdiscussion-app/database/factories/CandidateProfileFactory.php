<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CandidateProfile>
 */
class CandidateProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $skills = ['PHP', 'Laravel', 'Vue.js', 'React', 'Angular', 'Java', 'Python', 'AWS', 'Docker', 'MySQL'];

        return [
            'headline' => $this->faker->jobTitle(),
            'bio' => $this->faker->paragraph(3),
            'website' => $this->faker->url(),
            'experience_years' => $this->faker->numberBetween(1, 15),
            'skills' => $this->faker->randomElements($skills, $this->faker->numberBetween(2, 5)),
        ];
    }
}
