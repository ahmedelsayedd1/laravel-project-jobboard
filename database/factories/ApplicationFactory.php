<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application>
 */
class ApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id'=>\App\Models\User::factory(),
            'job_id'=>\App\Models\Job::factory(),
            'resume-path'=> 'resumes/' . $this->faker->uuid() . '.pdf',
            'resume-original-name'=> $this->faker->lastName() . '_cv.pdf',
            'cover-letter'=> $this->faker->paragraph(5),
            'candidate-name'=> $this->faker->name(),
            'candidate-phone'=> $this->faker->phoneNumber(),
            'candidate-email'=> $this->faker->safeEmail(),
            'status'=> $this->faker->randomElement(['approved','pending','rejected']),
        ];
    }
}
