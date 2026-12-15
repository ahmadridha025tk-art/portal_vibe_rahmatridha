<x-layouts.public title="Beranda — Portal Resmi Poliban" active="home">
    <section id="beranda" class="max-w-7xl mx-auto px-4 sm:px-6 pt-6 pb-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <div class="lg:col-span-8">
                <x-hero-slider :slides="$slides" />
            </div>
            <div class="lg:col-span-4">
                <x-announcement-panel :announcements="$announcements" />
            </div>
        </div>
    </section>

    <section id="sambutan" class="bg-light-surface-container-low border-y border-light-outline-variant py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                <div class="md:col-span-4 lg:col-span-3">
                    <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-3 shadow-sm max-w-xs">
                        <div class="aspect-[3/4] rounded-md overflow-hidden bg-light-surface-variant">
                            <img src="/images/director_portrait.jpg"
                                 alt="Potret Direktur Politeknik Negeri Banjarmasin"
                                 loading="lazy"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="pt-3 px-1">
                            <p class="font-title text-title-md text-light-on-surface">Joniriadi, S.ST., M.T.</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">Direktur Politeknik Negeri Banjarmasin</p>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-8 lg:col-span-9 flex flex-col gap-4">
                    <span class="font-label text-label-md text-light-primary">Sambutan Pimpinan</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
                        Sinergi Pendidikan Vokasi dan Dunia Industri untuk Kemajuan Banua
                    </h2>
                    <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-prose">
                        Selamat datang di portal resmi Politeknik Negeri Banjarmasin. Sebagai perguruan tinggi negeri vokasi pertama di Kalimantan Selatan, kami terus memperkuat kurikulum berbasis praktik, sertifikasi kompetensi, dan hilirisasi riset terapan agar setiap lulusan siap berkarya sejak hari pertama.
                    </p>
                    <div class="pt-2 flex flex-wrap items-center gap-4">
                        <a href="{{ route('profil') }}"
                           class="inline-flex items-center justify-center px-5 py-2.5 rounded-md bg-light-surface-container-lowest text-light-primary border border-light-outline-variant hover:bg-light-surface-variant transition-colors duration-state-change">
                            <span class="font-label text-label-lg">Baca Visi &amp; Misi</span>
                        </a>
                        <div class="flex items-center gap-6 px-2">
                            <div class="flex flex-col">
                                <span class="font-title text-title-lg text-light-primary tabular-nums">5 Jurusan</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">Rekayasa &amp; Tata Niaga</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-title text-title-lg text-light-primary tabular-nums">24 Prodi</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">Jenjang D2, D3, dan D4</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="berita" class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-primary">Kabar Kampus</span>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Berita Terbaru Poliban</h2>
            </div>

            <form action="{{ route('berita.index') }}" method="GET" role="search"
                  class="flex items-center w-full md:w-96 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-1 focus-within:border-light-primary transition-colors duration-state-change">
                <input type="search"
                       name="q"
                       aria-label="Cari berita berdasarkan kata kunci"
                       placeholder="Cari berita (misal: Expo, MoU, KMIPN)..."
                       class="w-full bg-transparent border-0 focus:ring-0 px-3 py-2 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant">
                <button type="submit"
                        aria-label="Cari berita"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                    <span class="font-label text-label-md">Cari</span>
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
            @foreach ($posts as $post)
                <x-news-card :post="$post" />
            @endforeach
        </div>
    </section>

    <section id="program-studi" class="bg-light-surface-container-low border-y border-light-outline-variant py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <x-section-heading
                eyebrow="Akademik & Jurusan"
                title="Program Studi Pilihan"
                actionLabel="Lihat Seluruh Program Studi"
                :actionUrl="route('program-studi')" />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                @foreach ($studyPrograms as $program)
                    <article class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-6 shadow-sm flex flex-col justify-between gap-4 h-full">
                        <div class="flex flex-col gap-2">
                            <header class="flex flex-col gap-1">
                                <span class="font-label text-label-sm text-light-secondary">{{ $program['degree'] }} • {{ strtoupper($program['department']) }}</span>
                                <h3 class="font-title text-title-lg text-light-on-surface">{{ $program['name'] }}</h3>
                            </header>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                {{ $program['description'] }}
                            </p>
                        </div>
                        <a href="{{ route('program-studi') }}" class="pt-3 border-t border-light-outline-variant flex items-center justify-between group">
                            <span class="font-label text-label-md text-light-primary group-hover:underline">Detail Program Studi</span>
                            <span class="material-symbols-outlined text-light-primary text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="fasilitas" class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
        <x-section-heading
            eyebrow="Sarana & Prasarana"
            title="Fasilitas Kampus"
            actionLabel="Lihat Semua Fasilitas"
            :actionUrl="route('fasilitas')" />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
            @foreach ($facilities as $facility)
                <article class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant overflow-hidden shadow-sm flex flex-col h-full">
                    <div class="aspect-video w-full bg-light-surface-variant overflow-hidden">
                        <img src="{{ $facility['image'] }}"
                             alt="{{ $facility['alt'] }}"
                             loading="lazy"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-5 flex flex-col gap-2 flex-1">
                        <span class="font-label text-label-sm text-light-secondary">{{ strtoupper($facility['category']) }}</span>
                        <h3 class="font-title text-title-lg text-light-on-surface text-balance">{{ $facility['name'] }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                            {{ $facility['description'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section id="prestasi" class="bg-light-surface-container-low border-y border-light-outline-variant py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <x-section-heading
                eyebrow="Rekognisi & Inovasi"
                title="Prestasi & Karya Mahasiswa"
                description="Capaian mahasiswa pada kompetisi akademik dan inovasi teknologi tepat guna."
                actionLabel="Lihat Semua Prestasi"
                :actionUrl="route('prestasi')" />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                @foreach ($achievements as $achievement)
                    <article class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-6 shadow-sm flex flex-col justify-between gap-4 h-full">
                        <div class="flex flex-col gap-3">
                            <div class="flex items-center justify-between gap-2">
                                <span @class([
                                    'inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-sm',
                                    'bg-success text-on-success' => $achievement['level'] === 'Internasional',
                                    'bg-light-secondary-container text-light-on-secondary-container' => $achievement['level'] !== 'Internasional',
                                ])>{{ $achievement['level'] }}</span>
                                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $achievement['year'] }}</span>
                            </div>
                            <h3 class="font-title text-title-lg text-light-on-surface text-balance">{{ $achievement['title'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $achievement['description'] }}</p>
                        </div>
                        <div class="pt-3 border-t border-light-outline-variant flex flex-col gap-0.5">
                            <span class="font-label text-label-md text-light-on-surface">{{ $achievement['team'] }}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $achievement['study_program'] }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="testimoni" class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <x-section-heading eyebrow="Suara Alumni & Mitra" title="Testimoni" />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
                @foreach ($testimonials as $testimonial)
                    <article class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-6 shadow-sm flex flex-col justify-between gap-4 h-full">
                        <p class="font-body text-body-lg text-light-on-surface text-pretty">
                            “{{ $testimonial['quote'] }}”
                        </p>
                        <header class="flex items-center gap-3 pt-2 border-t border-light-outline-variant">
                            <img src="{{ $testimonial['avatar'] }}"
                                 alt="Foto {{ $testimonial['name'] }}"
                                 loading="lazy"
                                 class="w-12 h-12 rounded-full object-cover shrink-0">
                            <div class="flex flex-col">
                                <h3 class="font-title text-title-md text-light-on-surface">{{ $testimonial['name'] }}</h3>
                                <p class="font-body text-body-sm text-light-on-surface-variant">{{ $testimonial['role'] }}</p>
                            </div>
                        </header>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
