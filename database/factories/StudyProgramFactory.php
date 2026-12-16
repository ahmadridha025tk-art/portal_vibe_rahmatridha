<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Teknik Informatika',
            'Sistem Informasi Kota Cerdas',
            'Teknik Mesin',
            'Teknik Elektro',
            'Akuntansi',
            'Administrasi Bisnis',
            'Teknik Listrik',
            'Teknik Sipil',
        ]) . ' ' . fake()->unique()->numerify('##');

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'level' => fake()->randomElement(['D3', 'D4', 'S2 Terapan']),
            'description' => fake()->paragraph(),
            'image_path' => null,
            'accreditation' => fake()->randomElement(['Unggul', 'Baik Sekali', 'Baik', 'A', 'B']),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }
}
