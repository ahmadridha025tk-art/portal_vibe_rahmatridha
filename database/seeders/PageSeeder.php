<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Page::query()->updateOrCreate(
            ['key' => Page::KEY_SAMBUTAN],
            [
                'title' => 'Sambutan Direktur',
                'content' => '<p>Selamat datang di portal resmi Politeknik Negeri Banjarmasin. Kami berkomitmen menyelenggarakan pendidikan vokasi yang berkualitas, relevan dengan kebutuhan industri, dan berdaya saing.</p><p>Melalui portal ini, kami menyajikan informasi resmi mengenai profil, program studi, prestasi, serta berbagai kegiatan civitas academica.</p>',
                'image_path' => null,
            ]
        );

        Page::query()->updateOrCreate(
            ['key' => Page::KEY_VISI_MISI],
            [
                'title' => 'Visi dan Misi',
                'content' => '<h3>Visi</h3><p>Menjadi politeknik negeri yang unggul dan berdaya saing di bidang vokasi.</p><h3>Misi</h3><ol><li>Menyelenggarakan pendidikan vokasi yang berkualitas.</li><li>Mengembangkan penelitian dan pengabdian kepada masyarakat yang bermanfaat.</li><li>Menjalin kerja sama dengan dunia usaha dan dunia industri.</li></ol>',
                'image_path' => null,
            ]
        );
    }
}
