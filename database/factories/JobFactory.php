<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Jop>
 */
class JobFactory extends Factory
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
            'description'=> $this->faker->paragraph(5),
            'requirements'=> $this->faker->sentence(10),
            'benefits'=> $this->faker->sentence(6),
            'location'=> $this->faker->city(),
            'category_id'=> \App\Models\Category::factory(),
            'title'=> $this->faker->jobtitle(),
            'salary-range'=> $this->faker->numberBetween(10000,20000),
            'work-type'=> $this->faker->randomElement(['remote','on-site']),
            'deadline'=> $this->faker->dateTimeBetween('+1 week','+2 week'),
            'status'=> $this->faker->randomElement(['approved','pending','rejected']),
            'keywords'=> $this->faker->words(5,true),
            'company-logo'=> 'logos/' . $this->faker->word() . '.png',
        ];
    }
}
