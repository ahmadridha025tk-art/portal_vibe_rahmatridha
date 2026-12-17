@props(['active' => ''])

@php
    $links = [
        ['label' => 'Beranda', 'url' => route('home'), 'key' => 'home'],
        ['label' => 'Profil', 'url' => route('profil'), 'key' => 'profil'],
        ['label' => 'Program Studi', 'url' => route('program-studi'), 'key' => 'program-studi'],
        ['label' => 'Fasilitas', 'url' => route('fasilitas'), 'key' => 'fasilitas'],
        ['label' => 'Prestasi & Karya', 'url' => route('prestasi'), 'key' => 'prestasi'],
        ['label' => 'Berita', 'url' => route('berita.index'), 'key' => 'berita'],
    ];
@endphp

<div class="bg-light-primary text-light-on-primary">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2 flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-4">
            <span class="inline-flex items-center gap-1.5 font-label text-label-sm">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                <span>Jl. Brigjen H. Hasan Basri, Banjarmasin</span>
            </span>
            <span class="hidden md:inline-flex items-center gap-1.5 font-label text-label-sm">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.745 3.745 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z"/></svg>
                <span>Terakreditasi Baik Sekali</span>
            </span>
        </div>
        <a href="{{ route('home') }}#tautan-si" class="font-label text-label-sm hover:underline">
            Sistem Informasi
        </a>
    </div>
</div>

<header x-data="{ open: false }" class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="Beranda Portal Poliban">
            <div class="w-10 h-10 rounded-md bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z"/></svg>
            </div>
            <div class="flex flex-col">
                <span class="font-title text-title-md text-light-on-surface leading-tight">Politeknik Negeri Banjarmasin</span>
                <span class="font-label text-label-sm text-light-on-surface-variant">Portal Resmi Institusi Vokasi</span>
            </div>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-6">
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}"
                   @class([
                       'font-label text-label-lg py-1 border-b-2 transition-colors duration-state-change',
                       'text-light-primary border-light-primary' => $active === $link['key'],
                       'text-light-on-surface-variant border-transparent hover:text-light-primary' => $active !== $link['key'],
                   ])>
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <button type="button"
                @click="open = !open"
                :aria-expanded="open ? 'true' : 'false'"
                aria-controls="mobile-nav"
                aria-label="Buka menu navigasi"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:bg-light-surface-variant transition-colors duration-state-change">
            <svg x-show="!open" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg><svg x-show="open" x-cloak class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <nav id="mobile-nav"
         x-show="open"
         x-cloak
         x-transition:enter="transition ease-surface-enter duration-surface-enter"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-surface-exit duration-surface-exit"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         aria-label="Navigasi Seluler"
         class="lg:hidden border-t border-light-outline-variant bg-light-surface-container-lowest px-4 py-4">
        <div class="flex flex-col gap-3">
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}"
                   @class([
                       'font-label text-label-lg py-1.5',
                       'text-light-primary' => $active === $link['key'],
                       'text-light-on-surface-variant' => $active !== $link['key'],
                   ])>
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>
    </nav>
</header>

