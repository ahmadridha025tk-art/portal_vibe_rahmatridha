<?php

namespace Database\Factories;

use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SiteLink>
 */
class SiteLinkFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'label' => fake()->company(),
            'url' => fake()->url(),
            'group' => SiteLink::GROUP_SISTEM_INFORMASI,
            'sort_order' => fake()->numberBetween(0, 20),
            'is_active' => true,
        ];
    }

    public function sistemInformasi(): static
    {
        return $this->state(fn (array $attributes) => ['group' => SiteLink::GROUP_SISTEM_INFORMASI]);
    }
}
