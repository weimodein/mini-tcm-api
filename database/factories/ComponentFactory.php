<?php

namespace Database\Factories;

use App\Models\Component;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Component>
 */
class ComponentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $component = fake()->unique()->randomElement([
            ['name' => 'login', 'route' => '/login'],
            ['name' => 'register', 'route' => '/register'],
            ['name' => 'logout', 'route' => '/logout'],
            ['name' => 'dashboard', 'route' => '/dashboard'],
            ['name' => 'profile', 'route' => '/profile'],
        ]);

        return [
            'name' => $component['name'],
            'route' => $component['route'],
            'description' => fake()->paragraph(),
        ];
    }
}
