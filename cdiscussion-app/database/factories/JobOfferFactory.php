<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\JobOffer>
 */
class JobOfferFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->jobTitle();
        return [
            'title' => $title,
            'slug' => \Illuminate\Support\Str::slug($title) . '-' . uniqid(),
            'description' => $this->faker->paragraphs(3, true),
            'location' => $this->faker->city(),
            'contract_type' => $this->faker->randomElement(['CDI', 'CDD', 'Freelance', 'Internship']),
            'salary_range' => $this->faker->randomElement(['30k-40k', '40k-50k', '50k-70k', '70k+']),
            'status' => 'active',
            'expires_at' => $this->faker->dateTimeBetween('now', '+3 months'),
        ];
    }
}
