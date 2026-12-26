<?php

namespace Database\Factories;

use App\Models\TestCase;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TestCase>
 */
class TestCaseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'steps' => fake()->sentences(5),
            'expected_result' => fake()->sentence(6),
            'status' => fake()->randomElement(['draft', 'approved', 'rejected']),
        ];
    }
}
