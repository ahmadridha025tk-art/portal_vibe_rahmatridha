<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);
        $published = fake()->boolean(70);

        return [
            'user_id' => User::factory(),
            'type' => fake()->randomElement([Post::TYPE_NEWS, Post::TYPE_ANNOUNCEMENT]),
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title) . '-' . fake()->unique()->numerify('###'),
            'excerpt' => fake()->sentence(18),
            'content' => collect(fake()->paragraphs(4))->map(fn ($p) => "<p>{$p}</p>")->implode("\n"),
            'image_path' => null,
            'status' => $published ? Post::STATUS_PUBLISHED : Post::STATUS_DRAFT,
            'published_at' => $published ? fake()->dateTimeBetween('-1 year', 'now') : null,
        ];
    }

    public function news(): static
    {
        return $this->state(fn (array $attributes) => ['type' => Post::TYPE_NEWS]);
    }

    public function announcement(): static
    {
        return $this->state(fn (array $attributes) => ['type' => Post::TYPE_ANNOUNCEMENT]);
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Post::STATUS_DRAFT,
            'published_at' => null,
        ]);
    }
}
