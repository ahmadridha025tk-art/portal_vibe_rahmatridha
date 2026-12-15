<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class PublicController extends Controller
{
    public function __construct()
    {
        View::share('siteLinks', $this->siteLinksData());
    }

    public function home()
    {
        return view('public.home', [
            'slides' => $this->heroSlidesData(),
            'announcements' => $this->announcementsData(),
            'posts' => collect($this->postsData())->take(3)->all(),
            'studyPrograms' => collect($this->studyProgramsData())->take(3)->all(),
            'facilities' => collect($this->facilitiesData())->take(3)->all(),
            'achievements' => collect($this->achievementsData())->take(3)->all(),
            'testimonials' => $this->testimonialsData(),
        ]);
    }

    public function profile()
    {
        return view('public.profile', [
            'profile' => $this->profileData(),
        ]);
    }

    public function studyPrograms()
    {
        $programs = $this->studyProgramsData();

        return view('public.study-programs', [
            'programs' => $programs,
            'departments' => collect($programs)->pluck('department')->unique()->values()->all(),
        ]);
    }

    public function facilities()
    {
        return view('public.facilities', [
            'facilities' => $this->facilitiesData(),
        ]);
    }

    public function achievements()
    {
        $achievements = $this->achievementsData();

        return view('public.achievements', [
            'achievements' => $achievements,
            'years' => collect($achievements)->pluck('year')->unique()->sortDesc()->values()->all(),
            'levels' => ['Internasional', 'Nasional', 'Regional'],
        ]);
    }

    public function newsIndex(Request $request)
    {
        $posts = $this->postsData();
        $categories = collect($posts)->pluck('category')->unique()->values()->all();

        $query = mb_substr(trim((string) $request->query('q', '')), 0, 100);
        $category = trim((string) $request->query('kategori', ''));

        if ($category !== '' && ! in_array($category, $categories, true)) {
            $category = '';
        }

        $filtered = collect($posts)->filter(function (array $post) use ($query, $category): bool {
            if ($category !== '' && $post['category'] !== $category) {
                return false;
            }

            if ($query === '') {
                return true;
            }

            $haystack = implode(' ', [
                $post['title'],
                $post['excerpt'],
                $post['category'],
                implode(' ', $post['tags']),
            ]);

            return str_contains(mb_strtolower($haystack), mb_strtolower($query));
        })->values()->all();

        return view('public.news.index', [
            'posts' => $filtered,
            'categories' => $categories,
            'query' => $query,
            'category' => $category,
            'totalPosts' => count($posts),
        ]);
    }

    public function newsShow(string $slug)
    {
        $posts = $this->postsData();
        $post = collect($posts)->firstWhere('slug', $slug);

        abort_unless($post, 404);

        $related = collect($posts)
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values()
            ->all();

        return view('public.news.show', [
            'post' => $post,
            'related' => $related,
        ]);
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function heroSlidesData(): array
    {
        return [
            [
                'badge' => 'Pendidikan Vokasi Unggul',
                'title' => 'Mencetak Talenta Vokasi Siap Industri di Kalimantan Selatan',
                'description' => 'Didukung 24 program studi terapan, bengkel praktikum modern, dan kemitraan erat dengan dunia usaha serta industri nasional.',
                'image' => '/images/hero_campus_poliban.jpg',
                'alt' => 'Gedung utama Kampus Politeknik Negeri Banjarmasin',
                'primary_label' => 'Jelajahi Program Studi',
                'primary_url' => route('program-studi'),
                'secondary_label' => 'Profil Kampus',
                'secondary_url' => route('profil'),
            ],
            [
                'badge' => 'Inovasi & Riset Terapan',
                'title' => 'Prestasi Mahasiswa di Ajang Nasional KMIPN VIII 2026',
                'description' => 'Tim mahasiswa Teknik Elektro dan Informatika menghadirkan solusi teknologi tepat guna untuk tantangan industri daerah.',
                'image' => '/images/hero_vocational_lab.jpg',
                'alt' => 'Mahasiswa berkolaborasi di laboratorium rekayasa Poliban',
                'primary_label' => 'Lihat Prestasi & Karya',
                'primary_url' => route('prestasi'),
                'secondary_label' => '',
                'secondary_url' => '',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function announcementsData(): array
    {
        return [
            [
                'date' => '04 Des 2026',
                'title' => 'Prodi D4 Teknik Bangunan Rawa Masuk Rumpun Ilmu Rekayasa Sipil',
                'url' => route('berita.index'),
            ],
            [
                'date' => '25 Mei 2026',
                'title' => 'Hasil Seleksi SNBT 2026 Diumumkan, Simak Jadwal Daftar Ulang',
                'url' => route('berita.index'),
            ],
            [
                'date' => '19 Feb 2026',
                'title' => 'Pengumuman Kelulusan Jalur Rekognisi Pembelajaran Lampau (RPL)',
                'url' => route('berita.index'),
            ],
            [
                'date' => '10 Jan 2026',
                'title' => 'Seleksi CPNS Kemdiktisaintek di Lingkungan Politeknik Negeri Banjarmasin',
                'url' => route('berita.index'),
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function postsData(): array
    {
        return [
            [
                'slug' => 'gubernur-kalsel-kunjungi-innovation-career-expo-2026',
                'category' => 'Kegiatan Kampus',
                'date' => '09 Desember 2026',
                'short_date' => '09 Des 2026',
                'title' => 'Gubernur Kalsel Kunjungi Innovation & Career Expo POLIBAN 2026',
                'excerpt' => 'Pameran karya inovasi mahasiswa dan bursa kerja industri mempertemukan ratusan pencari kerja vokasi dengan mitra perusahaan.',
                'image' => '/images/news_expo_2026.jpg',
                'alt' => 'Pengunjung menghadiri Innovation and Career Expo Poliban 2026',
                'caption' => 'Suasana pameran karya inovasi mahasiswa dan bursa kerja industri di Gedung Serbaguna Politeknik Negeri Banjarmasin.',
                'author' => 'Humas Poliban',
                'body' => [
                    'Politeknik Negeri Banjarmasin (Poliban) sukses menggelar Innovation & Career Expo 2026 yang dikunjungi langsung oleh Gubernur Kalimantan Selatan beserta jajaran Forum Koordinasi Pimpinan Daerah (Forkopimda). Kegiatan tahunan ini menjadi etalase produk riset terapan mahasiswa sekaligus jembatan rekrutmen langsung bersama lebih dari 30 mitra industri nasional.',
                    'Dalam tinjauannya ke sejumlah stan jurusan Teknik Elektro, Teknik Mesin, dan Teknik Sipil, Gubernur mengapresiasi kesiapan prototipe teknologi tepat guna yang dirancang untuk menjawab kebutuhan sektor pertambangan, perkebunan, serta tata kelola kota cerdas di Banua.',
                    'Selain pameran inovasi, rangkaian acara juga diisi dengan sesi wawancara kerja di tempat, lokakarya penyusunan portofolio karier bagi calon lulusan, serta penandatanganan komitmen penyerapan lulusan bersama perusahaan mitra.',
                ],
                'quote' => 'Sinergi antara pendidikan tinggi vokasi dan dunia usaha menjadi kunci mencetak tenaga kerja terampil yang langsung terserap di pasar kerja daerah maupun nasional.',
                'tags' => ['Vokasi', 'Karier', 'Expo 2026'],
            ],
            [
                'slug' => 'borong-5-penghargaan-anugerah-diktisaintek-2026',
                'category' => 'Prestasi Institusi',
                'date' => '09 Desember 2026',
                'short_date' => '09 Des 2026',
                'title' => 'Borong 5 Penghargaan Anugerah DIKTISAINTEK 2026, Poliban Buktikan Kualitas Tata Kelola',
                'excerpt' => 'Apresiasi nasional diraih pada bidang kerja sama industri, pelaporan akademik, dan keterbukaan informasi publik.',
                'image' => '/images/news_diktisaintek.jpg',
                'alt' => 'Pimpinan Poliban menerima penghargaan Anugerah DIKTISAINTEK 2026',
                'caption' => 'Pimpinan Poliban menerima penghargaan pada Anugerah DIKTISAINTEK 2026 di Jakarta.',
                'author' => 'Biro Akademik',
                'body' => [
                    'Politeknik Negeri Banjarmasin kembali meraih apresiasi nasional melalui Anugerah DIKTISAINTEK 2026. Lima kategori penghargaan diperoleh salah satunya untuk konsistensi tata kelola kerja sama industri dan pelaporan kinerja akademik.',
                    'Capaian ini menjadi validasi atas komitmen institusi dalam menjaga akuntabilitas layanan pendidikan vokasi sekaligus memperluas dampak hilirisasi riset bagi mitra daerah.',
                    'Ke depan, Poliban akan terus memperkuat sistem penjaminan mutu internal dan keterbukaan informasi publik sebagai bagian dari tata kelola perguruan tinggi yang berkelanjutan.',
                ],
                'quote' => 'Penghargaan ini merupakan hasil kerja kolektif seluruh sivitas akademika dalam menjaga mutu dan akuntabilitas institusi.',
                'tags' => ['Penghargaan', 'Tata Kelola', 'DIKTISAINTEK'],
            ],
            [
                'slug' => 'perkuat-sinergi-industri-mou-lima-mitra-strategis',
                'category' => 'Kerja Sama',
                'date' => '03 Desember 2026',
                'short_date' => '03 Des 2026',
                'title' => 'Perkuat Sinergi Industri, Poliban Tandatangani MoU dengan Lima Mitra Strategis',
                'excerpt' => 'Kerja sama mencakup program magang bersertifikat, dosen praktisi, dan penyelarasan kurikulum alat berat serta energi.',
                'image' => '/images/news_mou_industry.jpg',
                'alt' => 'Penandatanganan MoU Poliban bersama lima mitra industri',
                'caption' => 'Penandatanganan MoU antara Poliban dan lima mitra strategis di Aula Rektorat.',
                'author' => 'Humas Poliban',
                'body' => [
                    'Politeknik Negeri Banjarmasin menandatangani nota kesepahaman dengan lima mitra industri strategis. Kesepakatan ini difokuskan pada penyelarasan kurikulum, program magang bersertifikat, dan penempatan dosen praktisi di laboratorium kampus.',
                    'Lima mitra tersebut bergerak di bidang rekayasa alat berat, energi, logistik, teknologi informasi, dan agribisnis. Mereka akan terlibat langsung dalam penyusunan modul praktikum dan penilaian kompetensi lulusan.',
                    'Direktur Poliban menyampaikan bahwa kolaborasi ini menjadi upaya memastikan lulusan memiliki keterampilan yang relevan dengan kebutuhan dunia kerja yang terus berkembang.',
                ],
                'quote' => 'Kurikulum tidak boleh berjalan sendiri. Industri harus masuk sejak awal dalam merancang kompetensi lulusan.',
                'tags' => ['MoU', 'Industri', 'Magang'],
            ],
            [
                'slug' => 'mahasiswa-poliban-rai-medali-kmipn-viii-2026',
                'category' => 'Prestasi Institusi',
                'date' => '18 November 2026',
                'short_date' => '18 Nov 2026',
                'title' => 'Mahasiswa Poliban Raih Medali di Ajang Nasional KMIPN VIII 2026',
                'excerpt' => 'Tim mahasiswa Teknik Elektro dan Informatika membawa pulang penghargaan nasional lewat prototipe teknologi tepat guna.',
                'image' => '/images/hero_vocational_lab.jpg',
                'alt' => 'Tim mahasiswa Poliban berkolaborasi di laboratorium teknologi',
                'caption' => 'Tim mahasiswa Poliban saat mendemonstrasikan prototipe di laboratorium teknologi kampus.',
                'author' => 'Humas Poliban',
                'body' => [
                    'Kompetisi Mahasiswa Politeknik Nasional (KMIPN) VIII 2026 menjadi ajang pembuktian kemampuan mahasiswa Poliban. Tim dari Jurusan Teknik Elektro berhasil meraih medali melalui karya sistem pemantauan kualitas air berbasis IoT.',
                    'Prototipe yang dikembangkan memanfaatkan tenaga surya dan dapat digunakan pada lahan rawa untuk mendukung budidaya perikanan lokal. Tim juga mengintegrasikan dashboard pemantauan real time yang dapat diakses melalui perangkat mobile.',
                    'Pencapaian ini menjadi bagian dari rangkaian rekreasi akademik mahasiswa yang terus didorong melalui program riset terapan dan pendampingan dosen.',
                ],
                'quote' => 'Karya yang kami buat berangkat dari masalah nyata di lingkungan lahan basah Kalimantan Selatan.',
                'tags' => ['KMIPN', 'Prestasi Mahasiswa', 'IoT'],
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function studyProgramsData(): array
    {
        return [
            [
                'degree' => 'D4 Sarjana Terapan',
                'name' => 'Sistem Informasi Kota Cerdas',
                'department' => 'Teknik Elektro',
                'accreditation' => 'Baik Sekali',
                'description' => 'Rekayasa perangkat lunak, analitik data perkotaan, dan integrasi perangkat IoT.',
            ],
            [
                'degree' => 'D3 Ahli Madya',
                'name' => 'Teknik Informatika',
                'department' => 'Teknik Elektro',
                'accreditation' => 'Baik Sekali',
                'description' => 'Pengembangan aplikasi web, jaringan komputer, dan manajemen basis data perusahaan.',
            ],
            [
                'degree' => 'D4 Sarjana Terapan',
                'name' => 'Teknik Bangunan Rawa',
                'department' => 'Teknik Sipil & Kebumian',
                'accreditation' => 'Baik Sekali',
                'description' => 'Konstruksi infrastruktur lahan basah, fondasi tanah lunak, dan rekayasa tata air.',
            ],
            [
                'degree' => 'D3 Ahli Madya',
                'name' => 'Teknik Alat Berat',
                'department' => 'Teknik Mesin',
                'accreditation' => 'Unggul',
                'description' => 'Pemeliharaan sistem hidrolik, mesin diesel industri, dan diagnostik alat berat tambang.',
            ],
            [
                'degree' => 'D4 Sarjana Terapan',
                'name' => 'Akuntansi Lembaga Keuangan Syariah',
                'department' => 'Akuntansi',
                'accreditation' => 'Baik Sekali',
                'description' => 'Pelaporan keuangan syariah, audit perbankan, dan manajemen risiko lembaga keuangan.',
            ],
            [
                'degree' => 'D4 Sarjana Terapan',
                'name' => 'Bisnis Digital',
                'department' => 'Administrasi Bisnis',
                'accreditation' => 'Baik Sekali',
                'description' => 'Strategi pemasaran digital, niaga elektronik, dan pengembangan rintisan usaha berbasis teknologi.',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function facilitiesData(): array
    {
        return [
            [
                'category' => 'Bengkel & Laboratorium',
                'name' => 'Bengkel Teknik & Alat Berat',
                'description' => 'Area praktik terpadu dengan unit alat berat, mesin CNC, dan perangkat diagnostik berstandar industri.',
                'image' => '/images/facility_workshop.jpg',
                'alt' => 'Bengkel Praktikum Teknik Mesin dan Alat Berat Poliban',
            ],
            [
                'category' => 'Pusat Sumber Belajar',
                'name' => 'Perpustakaan Digital Terpadu',
                'description' => 'Akses koleksi referensi teknik, jurnal ilmiah elektronik, serta ruang diskusi kelompok yang nyaman.',
                'image' => '/images/facility_library.jpg',
                'alt' => 'Perpustakaan Digital Terpadu Poliban',
            ],
            [
                'category' => 'Ruang Konvensi',
                'name' => 'Auditorium & Gedung Serbaguna',
                'description' => 'Kapasitas hingga 1.000 peserta untuk wisuda, seminar nasional, bursa kerja, dan pameran inovasi.',
                'image' => '/images/facility_auditorium.jpg',
                'alt' => 'Gedung Serbaguna dan Auditorium Poliban',
            ],
            [
                'category' => 'Laboratorium Teknologi',
                'name' => 'Lab Rekayasa & Kota Cerdas',
                'description' => 'Ruang eksperimen IoT, sensor lingkungan, dan pemodelan data perkotaan untuk riset terapan mahasiswa.',
                'image' => '/images/hero_vocational_lab.jpg',
                'alt' => 'Laboratorium rekayasa dan kota cerdas Poliban',
            ],
            [
                'category' => 'Unit Produksi',
                'name' => 'Unit Jasa dan Produksi Mahasiswa',
                'description' => 'Wadah hilirisasi karya mahasiswa untuk layanan teknis, fabrikasi komponen, dan produk kreatif bermitra industri.',
                'image' => '/images/facility_workshop.jpg',
                'alt' => 'Area produksi dan jasa teknik mahasiswa Poliban',
            ],
            [
                'category' => 'Fasilitas Olahraga',
                'name' => 'Gedung Olahraga Terpadu',
                'description' => 'Sarana pembinaan jasmani mahasiswa dan kegiatan olahraga kampus dengan area lapangan serbaguna.',
                'image' => '/images/facility_auditorium.jpg',
                'alt' => 'Gedung kegiatan terpadu Poliban',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function testimonialsData(): array
    {
        return [
            [
                'quote' => 'Porsi praktik di bengkel dan proyek industri selama kuliah di Poliban membuat transisi saya ke tim engineering perusahaan teknologi berjalan sangat mulus.',
                'name' => 'Nisa Rahmawati, A.Md.Kom.',
                'role' => 'Alumni D3 Teknik Informatika • Software Engineer',
                'avatar' => '/images/avatar-alumni.svg',
            ],
            [
                'quote' => 'Lulusan Jurusan Teknik Mesin dan Alat Berat Poliban memiliki etos kerja lapangan dan standar keselamatan K3 yang sangat baik untuk operasional tambang dan manufaktur.',
                'name' => 'Hendra Kusuma, S.T.',
                'role' => 'Mitra Industri • Manajer Pemeliharaan Alat Berat',
                'avatar' => '/images/avatar-mitra.svg',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string|int>>
     */
    private function achievementsData(): array
    {
        return [
            [
                'year' => 2026,
                'level' => 'Nasional',
                'title' => 'Juara 1 Kategori IoT — KMIPN VIII 2026',
                'description' => 'Sistem pemantauan kualitas air lahan rawa tenaga surya untuk budidaya perikanan lokal.',
                'team' => 'Tim Bakilau Tech',
                'study_program' => 'D4 Sistem Informasi Kota Cerdas',
                'image' => '/images/achievement_iot_swamp.jpg',
                'alt' => 'Tim mahasiswa menguji sensor kualitas air berbasis IoT',
            ],
            [
                'year' => 2026,
                'level' => 'Nasional',
                'title' => 'Medali Perak Kompetisi Jembatan Indonesia (KJI)',
                'description' => 'Rancangan jembatan rangka baja ringan tahan korosi untuk akses wilayah perairan Kalimantan.',
                'team' => 'Tim Barito Truss',
                'study_program' => 'D4 Teknik Bangunan Rawa',
                'image' => '/images/achievement_bridge_model.jpg',
                'alt' => 'Mahasiswa teknik sipil mempresentasikan maket jembatan rangka',
            ],
            [
                'year' => 2025,
                'level' => 'Internasional',
                'title' => 'Finalis Terbaik Efisiensi Energi — Shell Eco-Marathon Asia',
                'description' => 'Prototipe kendaraan listrik urban konsep ringan dengan sistem manajemen baterai mandiri.',
                'team' => 'Tim Enggang EV Poliban',
                'study_program' => 'D4 Teknologi Rekayasa Otomotif',
                'image' => '/images/achievement_ev_prototype.jpg',
                'alt' => 'Mahasiswa teknik mesin merakit prototipe kendaraan listrik',
            ],
            [
                'year' => 2025,
                'level' => 'Nasional',
                'title' => 'Juara 2 Kontes Robot Indonesia — Divisi Industri',
                'description' => 'Lengan robot sortir logistik otomatis berbasis visi komputer dan kendali PLC industri.',
                'team' => 'Tim Otomasi Banua',
                'study_program' => 'D4 Teknologi Rekayasa Otomasi',
                'image' => '/images/hero_vocational_lab.jpg',
                'alt' => 'Mahasiswa di laboratorium otomasi industri',
            ],
            [
                'year' => 2024,
                'level' => 'Regional',
                'title' => 'Juara 1 Inovasi UMKM Digital Kalimantan Selatan',
                'description' => 'Platform kasir terpadu dan pembukuan keuangan syariah bagi pelaku usaha sasirangan lokal.',
                'team' => 'Tim Niaga Cerdas',
                'study_program' => 'D4 Bisnis Digital & ALKS',
                'image' => '/images/news_expo_2026.jpg',
                'alt' => 'Karya aplikasi bisnis digital mahasiswa di pameran inovasi',
            ],
            [
                'year' => 2024,
                'level' => 'Internasional',
                'title' => 'Best Paper — ASEAN Polytechnic Accounting Symposium',
                'description' => 'Kajian audit sistem informasi akuntansi berbasis cloud untuk koperasi sektor agroindustri.',
                'team' => 'Putri Ayu & Riko Pratama',
                'study_program' => 'D3 Sistem Informasi Akuntansi',
                'image' => '/images/news_diktisaintek.jpg',
                'alt' => 'Delegasi mahasiswa menerima penghargaan kompetisi akuntansi',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function profileData(): array
    {
        return [
            'eyebrow' => 'Tentang Poliban',
            'title' => 'Lembaga Pendidikan Tinggi Vokasi Pertama di Kalimantan Selatan',
            'description' => 'Berdiri sejak 23 September 1987, Politeknik Negeri Banjarmasin menyelenggarakan pendidikan vokasi jenjang Diploma II, Diploma III, dan Sarjana Terapan yang berorientasi pada penguasaan keterampilan teknis dan kemitraan industri.',
            'image' => '/images/hero_campus_poliban.jpg',
            'alt' => 'Kampus Politeknik Negeri Banjarmasin',
            'vision' => 'Menjadi Politeknik Unggul dan Berdaya Saing Global pada Bidang Vokasi Terapan Tahun 2030',
            'vision_note' => 'Berlandaskan inovasi teknologi, kearifan lokal lahan basah Kalimantan, dan tata kelola perguruan tinggi yang akuntabel.',
            'mission' => [
                'Menyelenggarakan pendidikan vokasi yang relevan dengan kebutuhan dunia usaha dan dunia industri.',
                'Mengembangkan penelitian terapan dan hilirisasi inovasi teknologi tepat guna bagi masyarakat Banua.',
                'Memperluas jejaring kerja sama strategis nasional dan internasional untuk peningkatan kompetensi lulusan.',
                'Mewujudkan tata kelola kelembagaan yang transparan, efektif, dan berorientasi layanan prima.',
            ],
            'facts' => [
                ['label' => 'Berdiri', 'value' => '1987'],
                ['label' => 'Jurusan', 'value' => '5'],
                ['label' => 'Program Studi', 'value' => '24'],
                ['label' => 'Akreditasi', 'value' => 'Baik Sekali'],
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function siteLinksData(): array
    {
        return [
            ['name' => 'SIAKAD Poliban', 'url' => '#'],
            ['name' => 'E-Learning LMS', 'url' => '#'],
            ['name' => 'Perpustakaan Digital', 'url' => '#'],
            ['name' => 'Portal Jurnal', 'url' => '#'],
            ['name' => 'Tracer Study', 'url' => '#'],
            ['name' => 'PPID & Layanan', 'url' => '#'],
        ];
    }
}
