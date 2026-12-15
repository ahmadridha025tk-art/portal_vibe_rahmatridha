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
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">location_on</span>
                <span>Jl. Brigjen H. Hasan Basri, Banjarmasin</span>
            </span>
            <span class="hidden md:inline-flex items-center gap-1.5 font-label text-label-sm">
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">verified</span>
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
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">account_balance</span>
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
            <span class="material-symbols-outlined text-title-lg" x-text="open ? 'close' : 'menu'" aria-hidden="true">menu</span>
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
