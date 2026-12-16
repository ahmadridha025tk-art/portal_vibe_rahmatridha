<x-layouts.app title="Beranda" metaDescription="Portal resmi Politeknik Negeri Banjarmasin. Informasi profil, program studi, fasilitas, berita, dan pengumuman kampus.">
    {{-- Hero Slider + Pengumuman (struktur Praktikum 8: hero kiri, pengumuman kanan) --}}
    <section id="beranda" class="bg-surface-low py-8 sm:py-10">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-stretch gap-6 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-8">
                <div class="relative overflow-hidden rounded-2xl border border-line/70 bg-[#13284a] text-white shadow-[0_10px_30px_rgba(15,36,69,0.12)]"
                     x-data="{ active: 0, total: {{ max($slides->count(), 1) }}, timer: null, start() { if (this.total < 2) return; this.stop(); this.timer = setInterval(() => this.next(), 5500); }, stop() { if (this.timer) { clearInterval(this.timer); this.timer = null; } }, next() { this.active = (this.active + 1) % this.total; }, prev() { this.active = (this.active - 1 + this.total) % this.total; }, go(i) { this.active = i; this.start(); } }"
                     x-init="start()" @mouseenter="stop()" @mouseleave="start()">
                    <div class="relative min-h-[420px] sm:min-h-[460px] lg:min-h-[500px]">
                        @forelse ($slides as $index => $slide)
                            <div x-show="active === {{ $index }}"
                                 x-transition:enter="transition ease-out duration-500"
                                 x-transition:enter-start="opacity-0"
                                 x-transition:enter-end="opacity-100"
                                 x-transition:leave="transition ease-in duration-300"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0"
                                 class="absolute inset-0"
                                 @if($index !== 0) style="display:none" @endif>
                                <img src="{{ $slide->image_url ?: 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1600&q=80' }}" alt="{{ $slide->title ?: 'Kampus Poliban' }}" class="absolute inset-0 h-full w-full object-cover" @if($index === 0) fetchpriority="high" @else loading="lazy" @endif>
                                <div class="absolute inset-0 bg-gradient-to-r from-[#0f2445]/92 via-[#0f2445]/68 to-[#0f2445]/20"></div>
                                <div class="relative flex min-h-[420px] items-end p-6 sm:min-h-[460px] sm:p-8 lg:min-h-[500px] lg:p-10">
                                    <div class="max-w-xl">
                                        <p class="inline-flex items-center gap-3 text-[12px] font-semibold tracking-[0.2em] text-accent uppercase">
                                            <span class="h-px w-8 bg-accent" aria-hidden="true"></span>
                                            <span>Portal Resmi Poliban</span>
                                        </p>
                                        <h1 class="mt-4 font-display text-[32px] font-semibold leading-[1.1] tracking-tight text-balance sm:text-[42px] lg:text-[48px]">
                                            {{ $slide->title ?: 'Politeknik Negeri Banjarmasin' }}
                                        </h1>
                                        @if($slide->subtitle)
                                            <p class="mt-4 max-w-lg text-[15px] leading-7 text-white/82 sm:text-[16px]">{{ $slide->subtitle }}</p>
                                        @endif
                                        <div class="mt-7 flex flex-wrap items-center gap-3">
                                            <a href="{{ $slide->button_url ?: route('program-studi') }}" class="inline-flex items-center gap-2 rounded-md bg-accent px-5 py-3 text-[14px] font-semibold text-[#291800] transition hover:bg-[#ffcb82]">
                                                <span>{{ $slide->button_text ?: 'Jelajahi Program Studi' }}</span>
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                                            </a>
                                            <a href="{{ route('profil') }}" class="inline-flex items-center gap-2 rounded-md border border-white/35 px-5 py-3 text-[14px] font-semibold text-white transition hover:bg-white/10">
                                                Profil Kampus
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="absolute inset-0">
                                <img src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1600&q=80" alt="Kampus Poliban" class="absolute inset-0 h-full w-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-r from-[#0f2445]/92 via-[#0f2445]/68 to-[#0f2445]/20"></div>
                                <div class="relative flex min-h-[420px] items-end p-6 sm:min-h-[460px] sm:p-8 lg:min-h-[500px] lg:p-10">
                                    <div class="max-w-xl">
                                        <p class="inline-flex items-center gap-3 text-[12px] font-semibold tracking-[0.2em] text-accent uppercase"><span class="h-px w-8 bg-accent" aria-hidden="true"></span><span>Portal Resmi Poliban</span></p>
                                        <h1 class="mt-4 font-display text-[32px] font-semibold leading-[1.1] tracking-tight sm:text-[42px] lg:text-[48px]">Politeknik Negeri Banjarmasin</h1>
                                        <p class="mt-4 max-w-lg text-[16px] leading-7 text-white/82">Pendidikan vokasi unggul, inovatif, dan berdaya saing.</p>
                                    </div>
                                </div>
                            </div>
                        @endforelse

                        @if($slides->count() > 1)
                            <div class="absolute bottom-4 right-4 z-10 flex items-center gap-2 sm:bottom-6 sm:right-6">
                                <button type="button" @click="prev(); start()" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white backdrop-blur transition hover:bg-white/20" aria-label="Slide sebelumnya">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/></svg>
                                </button>
                                <button type="button" @click="next(); start()" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white backdrop-blur transition hover:bg-white/20" aria-label="Slide berikutnya">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
                                </button>
                            </div>
                            <div class="absolute bottom-5 left-6 z-10 flex items-center gap-2 sm:left-8">
                                @foreach ($slides as $index => $slide)
                                    <button type="button" @click="go({{ $index }})" class="h-2.5 rounded-full transition-all duration-200" :class="active === {{ $index }} ? 'w-8 bg-accent' : 'w-2.5 bg-white/45 hover:bg-white/70'" aria-label="Ke slide {{ $index + 1 }}" :aria-current="active === {{ $index }} ? 'true' : 'false'"></button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4">
                <aside class="flex h-full flex-col rounded-2xl border border-line/80 bg-white p-6 shadow-[0_1px_2px_rgba(33,17,66,0.04)]">
                    <div class="flex items-center justify-between gap-3 border-b border-line/70 pb-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-accent/20 text-accent-dark">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M12 8v5l3 2M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z"/></svg>
                            </span>
                            <div>
                                <p class="font-display text-[22px] font-semibold leading-tight text-ink">Pengumuman</p>
                                <p class="text-[12px] text-ink-muted">Informasi penting kampus</p>
                            </div>
                        </div>
                        <span class="rounded-full bg-primary/10 px-2.5 py-1 text-[11px] font-semibold text-primary">{{ $announcements->count() }} Terbaru</span>
                    </div>
                    <div class="mt-5 flex-1 space-y-5">
                        @forelse ($announcements as $item)
                            <a href="{{ route('berita.show', $item->slug) }}" class="group block border-b border-line/70 pb-5 last:border-0 last:pb-0">
                                <p class="text-[12px] font-semibold tracking-wide text-accent-dark uppercase">{{ optional($item->published_at)->translatedFormat('d M Y') }}</p>
                                <h3 class="mt-2 text-[15px] font-semibold leading-7 text-ink transition group-hover:text-primary">{{ $item->title }}</h3>
                                @if($item->excerpt)
                                    <p class="mt-1.5 line-clamp-2 text-[13px] leading-6 text-ink-muted">{{ $item->excerpt }}</p>
                                @endif
                            </a>
                        @empty
                            <p class="text-sm text-ink-muted">Belum ada pengumuman.</p>
                        @endforelse
                    </div>
                    <a href="{{ route('berita.index') }}" class="mt-5 inline-flex items-center justify-between border-t border-line/70 pt-4 text-[14px] font-semibold text-primary transition hover:gap-2">
                        <span>Lihat Semua Pengumuman</span>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                    </a>
                </aside>
            </div>
        </div>
    </section>

    {{-- Sambutan Pimpinan --}}
    <section id="sambutan" class="bg-white py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:items-center lg:px-8">
            <div class="lg:col-span-5">
                <div class="relative">
                    <div class="absolute -left-4 -top-4 h-28 w-28 rounded-2xl bg-accent/20" aria-hidden="true"></div>
                    <div class="absolute -bottom-4 -right-4 h-28 w-28 rounded-2xl bg-primary/10" aria-hidden="true"></div>
                    <img src="{{ $sambutan?->image_url ?: 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=800&q=80' }}" alt="Pimpinan Politeknik Negeri Banjarmasin" class="relative aspect-[4/5] w-full rounded-2xl object-cover shadow-[0_16px_40px_rgba(33,17,66,0.12)]" loading="lazy">
                </div>
            </div>
            <div class="lg:col-span-7">
                <x-section-heading label="Sambutan Pimpinan" :title="$sambutan?->title ?: 'Sambutan Direktur'" />
                <div class="mt-6 space-y-5 text-[15px] leading-8 text-ink-muted">
                    @foreach (preg_split("/\n\s*\n/", trim(strip_tags((string) ($sambutan?->content ?? 'Selamat datang di portal resmi Politeknik Negeri Banjarmasin.')))) as $i => $paragraph)
                        @if(trim($paragraph) !== '')
                            @if($i === 0)
                                <p class="text-[18px] leading-9 text-ink/90"><span class="font-display text-[42px] leading-none text-accent">"</span>{{ trim($paragraph) }}</p>
                            @else
                                <p>{{ trim($paragraph) }}</p>
                            @endif
                        @endif
                    @endforeach
                </div>
                <div class="mt-8 border-l-4 border-accent pl-5">
                    <p class="font-display text-[22px] font-semibold text-ink">Pimpinan Politeknik Negeri Banjarmasin</p>
                    <p class="mt-1 text-[14px] font-medium text-primary">Politeknik Negeri Banjarmasin</p>
                </div>
                <a href="{{ route('profil') }}" class="mt-8 inline-flex items-center gap-2 text-[14px] font-semibold text-primary transition hover:gap-3">
                    <span>Selengkapnya tentang Poliban</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                </a>
            </div>
        </div>
    </section>

    {{-- Berita Terbaru --}}
    <section id="berita" class="bg-surface-low py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <x-section-heading label="Kabar Kampus" title="Berita Terbaru" subtitle="Kabar kegiatan, prestasi, dan informasi terbaru dari Politeknik Negeri Banjarmasin." />
                </div>
                <form action="{{ route('berita.index') }}" method="GET" role="search" class="flex w-full items-center gap-2 rounded-xl border border-line/80 bg-white p-2 shadow-sm lg:max-w-md">
                    <label class="sr-only" for="cari-berita-home">Cari berita</label>
                    <input id="cari-berita-home" type="search" name="q" placeholder="Cari berita..." class="w-full rounded-md border-0 bg-transparent px-3 py-2 text-sm text-ink placeholder:text-ink-muted focus:outline-none focus:ring-0">
                    <button type="submit" class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-dark">
                        Cari
                    </button>
                </form>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($posts as $item)
                    <x-news-card :post="$item" />
                @empty
                    <p class="text-ink-muted">Belum ada berita terbit.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Program Studi --}}
    <section id="program-studi" class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading label="Akademik" title="Program Studi Pilihan" subtitle="Program studi vokasi yang dirancang untuk menjawab kebutuhan kompetensi dunia kerja." />
                <a href="{{ route('program-studi') }}" class="inline-flex shrink-0 items-center gap-2 text-[14px] font-semibold text-primary transition hover:gap-3">
                    <span>Lihat semua program studi</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                </a>
            </div>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @forelse ($studyPrograms as $prodi)
                    <article class="rounded-2xl border border-line/80 bg-surface-low/50 p-6 transition duration-200 hover:border-primary/30 hover:bg-white hover:shadow-[0_10px_24px_rgba(0,85,144,0.08)]">
                        <div class="flex items-start justify-between gap-4">
                            <span class="inline-flex rounded-md bg-primary/10 px-3 py-1 text-[12px] font-bold tracking-wide text-primary">{{ $prodi->level ?: 'Prodi' }}</span>
                            @if($prodi->accreditation)<span class="rounded-full bg-accent/20 px-3 py-1 text-[11px] font-semibold text-accent-dark">{{ $prodi->accreditation }}</span>@endif
                        </div>
                        <h3 class="mt-5 font-display text-[22px] font-semibold leading-snug text-ink">{{ $prodi->name }}</h3>
                        <p class="mt-3 text-[14px] leading-7 text-ink-muted">{{ $prodi->description }}</p>
                        <a href="{{ route('program-studi') }}" class="mt-5 inline-flex items-center gap-2 text-[13px] font-semibold text-primary">
                            <span>Detail Program Studi</span>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                        </a>
                    </article>
                @empty
                    <p class="text-ink-muted">Belum ada data program studi.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Fasilitas --}}
    <section id="fasilitas" class="bg-surface-low py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading label="Sarana & Prasarana" title="Fasilitas Kampus" subtitle="Sarana dan prasarana yang mendukung pembelajaran vokasi berbasis praktik." />
                <a href="{{ route('fasilitas') }}" class="inline-flex shrink-0 items-center gap-2 text-[14px] font-semibold text-primary transition hover:gap-3">
                    <span>Lihat semua fasilitas</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                </a>
            </div>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @forelse ($facilities as $item)
                    <article class="group overflow-hidden rounded-2xl border border-line/80 bg-white shadow-[0_1px_2px_rgba(33,17,66,0.04)]">
                        <div class="overflow-hidden bg-surface-low">
                            <img src="{{ $item->image_url ?: 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1000&q=80' }}" alt="{{ $item->name }}" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-[1.02]">
                        </div>
                        <div class="p-6">
                            <h3 class="font-display text-[22px] font-semibold text-ink">{{ $item->name }}</h3>
                            <p class="mt-3 text-[14px] leading-7 text-ink-muted">{{ $item->description }}</p>
                        </div>
                    </article>
                @empty
                    <p class="text-ink-muted">Belum ada data fasilitas.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Prestasi & Karya --}}
    <section id="prestasi" class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading label="Prestasi & Karya" title="Prestasi Mahasiswa" subtitle="Capaian mahasiswa Poliban di tingkat lokal, nasional, dan internasional." />
                <a href="{{ route('prestasi') }}" class="inline-flex shrink-0 items-center gap-2 text-[14px] font-semibold text-primary transition hover:gap-3">
                    <span>Lihat semua prestasi</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/></svg>
                </a>
            </div>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @forelse ($achievements as $item)
                    <article class="rounded-2xl border border-line/80 bg-surface-low/40 p-6">
                        <div class="flex items-center justify-between gap-3">
                            <span class="inline-flex rounded-full bg-accent/20 px-3 py-1 text-[11px] font-semibold text-accent-dark">{{ $item->level ?: 'Prestasi' }}</span>
                            <span class="font-mono text-[12px] text-ink-muted tabular-nums">{{ $item->year }}</span>
                        </div>
                        <h3 class="mt-4 font-display text-[22px] font-semibold leading-snug text-ink">{{ $item->title }}</h3>
                        <p class="mt-3 text-[14px] leading-7 text-ink-muted">{{ $item->description }}</p>
                        <div class="mt-5 border-t border-line/70 pt-4">
                            <p class="text-[13px] font-semibold text-ink">{{ $item->student_name }}</p>
                            <p class="text-[12px] text-ink-muted">{{ $item->studyProgram?->name ?: 'Politeknik Negeri Banjarmasin' }}</p>
                        </div>
                    </article>
                @empty
                    <p class="text-ink-muted">Belum ada data prestasi.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Testimoni --}}
    <section id="testimoni" class="bg-primary py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading label="Suara Civitas Akademika" title="Apa Kata Mereka" subtitle="Pengalaman alumni, mahasiswa, dan mitra industri bersama Politeknik Negeri Banjarmasin." align="center" :light="true" />
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @forelse ($testimonials as $item)
                    <article class="rounded-2xl border border-white/10 bg-white/8 p-7 backdrop-blur-sm">
                        <div class="flex gap-1 text-accent" aria-label="Testimoni">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 2.5 12.3 7l4.9.7-3.6 3.5.9 4.8L10 13.8 5.5 16l.9-4.8L2.8 7.7 7.7 7 10 2.5Z"/></svg>
                            @endfor
                        </div>
                        <p class="mt-5 text-[15px] leading-8 text-white/86">"{{ $item->content }}"</p>
                        <div class="mt-6 flex items-center gap-3 border-t border-white/10 pt-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-accent/20 font-display text-[16px] font-semibold text-accent">
                                {{ mb_substr($item->name, 0, 1) }}
                            </span>
                            <div>
                                <p class="text-[14px] font-semibold text-white">{{ $item->name }}</p>
                                <p class="text-[12px] text-white/65">{{ $item->role_or_origin }}</p>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="text-white/80">Belum ada testimoni.</p>
                @endforelse
            </div>
        </div>
    </section>
</x-layouts.app>
