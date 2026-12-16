<?php

namespace Database\Factories;

use App\Models\Achievement;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Achievement>
 */
class AchievementFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = rtrim(fake()->unique()->sentence(5), '.');
        $type = fake()->randomElement([Achievement::TYPE_PRESTASI, Achievement::TYPE_KARYA]);

        return [
            'study_program_id' => StudyProgram::factory(),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numerify('###'),
            'student_name' => fake()->name(),
            'type' => $type,
            'level' => fake()->randomElement(['Lokal', 'Nasional', 'Internasional']),
            'year' => (int) fake()->numberBetween(2020, 2026),
            'description' => fake()->paragraph(),
            'image_path' => null,
            'is_active' => true,
        ];
    }

    public function prestasi(): static
    {
        return $this->state(fn (array $attributes) => ['type' => Achievement::TYPE_PRESTASI]);
    }

    public function karya(): static
    {
        return $this->state(fn (array $attributes) => ['type' => Achievement::TYPE_KARYA]);
    }
}
