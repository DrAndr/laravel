<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence();
        return [
            'slug' => fake()->unique()->slug(),
            'title' => $title,
            'content' => fake()->paragraphs(3, true),
            'category_id' => \App\Models\Category::inRandomOrder()->first()->id,
            'user_id' => \App\Models\User::inRandomOrder()->first()->id,
            'image' => fake()->imageUrl(),
            'published_at' => fake()->optional()->dateTimeBetween('-1 years', 'now'),
        ];
    }
}
