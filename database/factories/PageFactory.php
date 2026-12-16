<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Page>
 */
class PageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => fake()->unique()->slug(2),
            'title' => fake()->sentence(4),
            'content' => collect(fake()->paragraphs(3))->map(fn ($p) => "<p>{$p}</p>")->implode("\n"),
            'image_path' => null,
        ];
    }

    public function sambutan(): static
    {
        return $this->state(fn (array $attributes) => [
            'key' => Page::KEY_SAMBUTAN,
            'title' => 'Sambutan Direktur',
        ]);
    }

    public function visiMisi(): static
    {
        return $this->state(fn (array $attributes) => [
            'key' => Page::KEY_VISI_MISI,
            'title' => 'Visi dan Misi',
        ]);
    }
}
