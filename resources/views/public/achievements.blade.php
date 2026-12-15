<x-layouts.public title="Prestasi & Karya Mahasiswa — Portal Poliban" active="prestasi">
<div x-data="{
        year: 'semua',
        level: 'semua',
        visible: {{ count($achievements) }},
        apply() {
            this.visible = Array.from(this.$refs.grid.children).filter(card =>
                (this.year === 'semua' || card.dataset.year === this.year) &&
                (this.level === 'semua' || card.dataset.level === this.level)
            ).length;
        },
        reset() {
            this.year = 'semua';
            this.level = 'semua';
            this.$nextTick(() => this.apply());
        }
     }"
     x-init="apply()">
    <section id="prestasi-mahasiswa" class="bg-light-surface-container-low border-b border-light-outline-variant py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col gap-6">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="font-label text-label-md hover:text-light-primary hover:underline">Beranda</a>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
                <span class="font-label text-label-md text-light-on-surface">Prestasi &amp; Karya Mahasiswa</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="flex flex-col gap-2 max-w-2xl">
                    <span class="font-label text-label-md text-light-primary">Etalase Rekognisi &amp; Inovasi</span>
                    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
                        Prestasi &amp; Karya Mahasiswa Poliban
                    </h1>
                    <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                        Dokumentasi capaian kejuaraan akademik, inovasi teknologi tepat guna, serta karya terapan mahasiswa Politeknik Negeri Banjarmasin.
                    </p>
                </div>

                <div class="grid grid-cols-3 gap-3 sm:gap-4 shrink-0">
                    <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant px-4 py-3 flex flex-col">
                        <span class="font-title text-title-lg text-light-primary tabular-nums">{{ count($achievements) }}</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Total Prestasi</span>
                    </div>
                    <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant px-4 py-3 flex flex-col">
                        <span class="font-title text-title-lg text-light-primary tabular-nums">{{ collect($achievements)->where('level', 'Nasional')->count() }}</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Tingkat Nasional</span>
                    </div>
                    <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant px-4 py-3 flex flex-col">
                        <span class="font-title text-title-lg text-light-secondary tabular-nums">{{ collect($achievements)->where('level', 'Internasional')->count() }}</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Internasional</span>
                    </div>
                </div>
            </div>

            <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-4">
                    <div class="flex items-center gap-2">
                        <label for="filter-tahun" class="font-label text-label-md text-light-on-surface">Tahun:</label>
                        <select id="filter-tahun"
                                x-model="year"
                                @change="apply()"
                                class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0">
                            <option value="semua">Semua Tahun</option>
                            @foreach ($years as $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <label for="filter-tingkat" class="font-label text-label-md text-light-on-surface">Tingkat:</label>
                        <select id="filter-tingkat"
                                x-model="level"
                                @change="apply()"
                                class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0">
                            <option value="semua">Semua Tingkat</option>
                            @foreach ($levels as $level)
                                <option value="{{ $level }}">{{ $level }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-between md:justify-end gap-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-surface-container text-light-primary border border-light-outline-variant tabular-nums">
                        <span class="font-label text-label-md" x-text="visible + ' Prestasi Ditampilkan'">{{ count($achievements) }} Prestasi Ditampilkan</span>
                    </span>
                    <button type="button" @click="reset()" class="font-label text-label-md text-light-primary hover:underline">
                        Reset Filter
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
        <div x-ref="grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
            @foreach ($achievements as $achievement)
                <article data-year="{{ $achievement['year'] }}"
                         data-level="{{ $achievement['level'] }}"
                         x-show="(year === 'semua' || $el.dataset.year === year) && (level === 'semua' || $el.dataset.level === level)"
                         x-cloak
                         class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant overflow-hidden shadow-sm flex flex-col h-full">
                    <div class="aspect-video w-full bg-light-surface-variant overflow-hidden">
                        <img src="{{ $achievement['image'] }}"
                             alt="{{ $achievement['alt'] }}"
                             loading="lazy"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-5 flex flex-col justify-between gap-4 flex-1">
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between gap-2">
                                <span @class([
                                    'inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-sm',
                                    'bg-success text-on-success' => $achievement['level'] === 'Internasional',
                                    'bg-light-secondary-container text-light-on-secondary-container' => $achievement['level'] !== 'Internasional',
                                ])>{{ $achievement['level'] }}</span>
                                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $achievement['year'] }}</span>
                            </div>
                            <h2 class="font-title text-title-lg text-light-on-surface text-balance">
                                {{ $achievement['title'] }}
                            </h2>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                {{ $achievement['description'] }}
                            </p>
                        </div>
                        <footer class="pt-3 border-t border-light-outline-variant flex flex-col gap-0.5">
                            <span class="font-label text-label-md text-light-on-surface">{{ $achievement['team'] }}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $achievement['study_program'] }}</span>
                        </footer>
                    </div>
                </article>
            @endforeach
        </div>

        <div x-show="visible === 0"
             x-cloak
             class="mt-6 bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-10 flex flex-col items-center text-center gap-3">
            <span class="material-symbols-outlined text-headline-lg text-light-on-surface-variant" aria-hidden="true">emoji_events</span>
            <h2 class="font-title text-title-lg text-light-on-surface">Belum Ada Data yang Cocok</h2>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-prose">
                Tidak ditemukan prestasi atau karya mahasiswa pada kombinasi tahun dan tingkat yang dipilih.
            </p>
            <button type="button" @click="reset()" class="px-5 py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                Tampilkan Semua Prestasi
            </button>
        </div>

        <div class="mt-8 pt-6 border-t border-light-outline-variant flex flex-col sm:flex-row items-center justify-between gap-4">
            <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">
                Menampilkan seluruh {{ count($achievements) }} prestasi
            </span>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-light-primary hover:underline">
                <span>Kembali ke Beranda</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </section>
</div>
</x-layouts.public>
