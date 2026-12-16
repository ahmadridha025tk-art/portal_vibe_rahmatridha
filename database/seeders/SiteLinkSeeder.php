<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $links = [
            ['label' => 'SIAKAD', 'url' => 'https://siakad.poliban.ac.id', 'group' => SiteLink::GROUP_SISTEM_INFORMASI, 'sort_order' => 1],
            ['label' => 'E-Learning', 'url' => 'https://elearning.poliban.ac.id', 'group' => SiteLink::GROUP_SISTEM_INFORMASI, 'sort_order' => 2],
            ['label' => 'Perpustakaan', 'url' => 'https://perpustakaan.poliban.ac.id', 'group' => SiteLink::GROUP_SISTEM_INFORMASI, 'sort_order' => 3],
            ['label' => 'PMB', 'url' => 'https://pmb.poliban.ac.id', 'group' => SiteLink::GROUP_SISTEM_INFORMASI, 'sort_order' => 4],
        ];

        foreach ($links as $link) {
            SiteLink::query()->updateOrCreate(
                ['label' => $link['label'], 'group' => $link['group']],
                $link + ['is_active' => true]
            );
        }
    }
}
