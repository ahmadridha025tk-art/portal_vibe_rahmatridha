<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'subtitle' => fake()->sentence(12),
            'image_path' => 'hero-slides/placeholder.jpg',
            'button_text' => fake()->randomElement(['Selengkapnya', 'Lihat Program Studi', 'Daftar Sekarang', null]),
            'button_url' => fake()->randomElement(['/profil', '/program-studi', '/berita', null]),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }
}
