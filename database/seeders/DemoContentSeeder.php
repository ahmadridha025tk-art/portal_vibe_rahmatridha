<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first();

        StudyProgram::factory()->count(4)->create();
        Facility::factory()->count(4)->create();
        HeroSlide::factory()->count(2)->create();
        Testimonial::factory()->count(3)->create();

        $programs = StudyProgram::query()->get();

        Post::factory()->count(3)->news()->published()->create([
            'user_id' => $admin?->id,
        ]);

        Post::factory()->count(2)->announcement()->published()->create([
            'user_id' => $admin?->id,
        ]);

        Achievement::factory()->count(3)->prestasi()->create([
            'study_program_id' => $programs->random()->id,
            'year' => 2025,
            'level' => 'Nasional',
        ]);

        Achievement::factory()->count(2)->karya()->create([
            'study_program_id' => $programs->random()->id,
            'year' => 2024,
            'level' => 'Lokal',
        ]);
    }
}
