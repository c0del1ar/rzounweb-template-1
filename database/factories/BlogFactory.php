<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Blog>
 */
class BlogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'excerpt' => fake()->paragraph(),
            'image' => fake()->imageUrl(),
            'content' => fake()->paragraph(),
            'published_at' => now(),
            'published' => fake()->boolean(),
            'author' => User::where('role', 'admin')->get()->random()->name,
        ];
    }
}
