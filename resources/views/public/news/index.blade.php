@php
    $baseQuery = $query !== '' ? ['q' => $query] : [];
@endphp

<x-layouts.public title="Pusat Berita — Portal Poliban" active="berita">
    <section id="pencarian-berita" class="bg-light-surface-container-low border-b border-light-outline-variant py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col gap-5">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="font-label text-label-md hover:text-light-primary hover:underline">Beranda</a>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
                <span class="font-label text-label-md text-light-on-surface">Berita</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
                        Pusat Berita &amp; Artikel Kampus
                    </h1>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Telusuri liputan kegiatan akademik, kerja sama industri, dan informasi resmi Politeknik Negeri Banjarmasin.
                    </p>
                </div>

                <form action="{{ route('berita.index') }}" method="GET" role="search"
                      class="flex items-center w-full lg:w-96 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-1 focus-within:border-light-primary transition-colors duration-state-change">
                    <input type="search"
                           name="q"
                           value="{{ $query }}"
                           aria-label="Cari berita berdasarkan kata kunci"
                           placeholder="Cari kata kunci (misal: Expo, MoU, KMIPN)..."
                           class="w-full bg-transparent border-0 focus:ring-0 px-3 py-2 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant">
                    @if ($category !== '')
                        <input type="hidden" name="kategori" value="{{ $category }}">
                    @endif
                    <button type="submit"
                            aria-label="Cari berita"
                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change shrink-0">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                        <span class="font-label text-label-md">Cari</span>
                    </button>
                </form>
            </div>

            <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter kategori berita">
                @foreach (array_merge(['Semua Kategori'], $categories) as $item)
                    @php
                        $isActive = $item === 'Semua Kategori' ? $category === '' : $category === $item;
                        $href = $item === 'Semua Kategori'
                            ? route('berita.index', $baseQuery)
                            : route('berita.index', $baseQuery + ['kategori' => $item]);
                    @endphp
                    <a href="{{ $href }}"
                       @class([
                           'px-3.5 py-1.5 rounded-full font-label text-label-md transition-colors duration-state-change border',
                           'bg-light-primary text-light-on-primary border-light-primary' => $isActive,
                           'bg-light-surface-container-lowest text-light-on-surface border-light-outline-variant hover:bg-light-surface-variant' => ! $isActive,
                       ])>
                        {{ $item }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <p class="font-body text-body-md text-light-on-surface-variant">
                @if ($query !== '')
                    Menampilkan <span class="font-label text-label-md text-light-primary">{{ count($posts) }}</span> berita untuk kata kunci
                    <span class="font-label text-label-md text-light-on-surface">“{{ $query }}”</span>.
                @else
                    Menampilkan <span class="font-label text-label-md text-light-primary">{{ count($posts) }}</span> dari {{ $totalPosts }} berita terbaru.
                @endif
            </p>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-primary border border-light-outline-variant tabular-nums">
                <span class="font-label text-label-md">{{ count($posts) }} Artikel</span>
            </span>
        </div>

        @if (count($posts) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @foreach ($posts as $post)
                    <x-news-card :post="$post" />
                @endforeach
            </div>
        @else
            <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-10 flex flex-col items-center text-center gap-3">
                <span class="material-symbols-outlined text-headline-md text-light-on-surface-variant" aria-hidden="true">search_off</span>
                <h2 class="font-title text-title-lg text-light-on-surface">Berita Tidak Ditemukan</h2>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-prose">
                    Tidak ada berita yang cocok dengan kata kunci atau kategori yang dipilih. Coba kata kunci lain atau tampilkan seluruh berita.
                </p>
                <a href="{{ route('berita.index') }}"
                   class="px-4 py-2 rounded-md bg-light-surface-container text-light-primary font-label text-label-md hover:bg-light-surface-variant transition-colors duration-state-change">
                    Tampilkan Semua Berita
                </a>
            </div>
        @endif

        <div class="mt-8 pt-6 border-t border-light-outline-variant flex flex-col sm:flex-row items-center justify-between gap-4">
            <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">
                Halaman 1 / 1
            </span>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1.5 rounded-md border border-light-outline-variant text-light-on-surface-variant opacity-50 cursor-not-allowed font-label text-label-md">Sebelumnya</span>
                <span class="px-3.5 py-1.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-md tabular-nums">1</span>
                <span class="px-3 py-1.5 rounded-md border border-light-outline-variant text-light-on-surface-variant opacity-50 cursor-not-allowed font-label text-label-md">Berikutnya</span>
            </div>
        </div>
    </section>
</x-layouts.public>
