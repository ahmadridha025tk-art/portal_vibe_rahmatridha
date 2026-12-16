@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'pattern' => 'home'],
        ['label' => 'Profil', 'route' => 'profil', 'pattern' => 'profil'],
        ['label' => 'Program Studi', 'route' => 'program-studi', 'pattern' => 'program-studi'],
        ['label' => 'Fasilitas', 'route' => 'fasilitas', 'pattern' => 'fasilitas'],
        ['label' => 'Prestasi', 'route' => 'prestasi', 'pattern' => 'prestasi*'],
        ['label' => 'Berita', 'route' => 'berita.index', 'pattern' => 'berita.*'],
    ];
@endphp

<header class="sticky top-0 z-50 border-b border-line/70 bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/90" x-data="{ open: false }">
    <div class="bg-primary text-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2 text-[12px] tracking-wide sm:px-6 lg:px-8">
            <p class="flex items-center gap-2">
                <span class="inline-block h-2 w-2 rounded-full bg-accent" aria-hidden="true"></span>
                <span class="font-medium">Portal Resmi Politeknik Negeri Banjarmasin</span>
            </p>
            <p class="hidden text-white/85 md:block">Unggul, Inovatif, Berdaya Saing</p>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="group flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-primary text-white shadow-sm ring-1 ring-primary/20">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 3 3 8l9 5 9-5-9-5Z" fill="currentColor" fill-opacity=".9"/>
                        <path d="M7 10.5V14c0 .3.2.6.5.8 1.3.8 2.9 1.2 4.5 1.2s3.2-.4 4.5-1.2c.3-.2.5-.5.5-.8v-3.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                        <path d="M20 9.5V14" stroke="#FDBF68" stroke-width="1.6" stroke-linecap="round"/>
                        <circle cx="20" cy="15.2" r="1" fill="#FDBF68"/>
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block font-display text-[20px] font-semibold tracking-tight text-ink sm:text-[22px]">Poliban</span>
                    <span class="block text-[11px] font-medium tracking-[0.16em] text-ink-muted uppercase">Politeknik Negeri Banjarmasin</span>
                </span>
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['pattern']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="relative rounded-md px-4 py-2 text-[14px] font-medium transition-colors duration-150 {{ $active ? 'text-primary' : 'text-ink-muted hover:text-primary hover:bg-surface-low' }}"
                       @if($active) aria-current="page" @endif>
                        {{ $item['label'] }}
                        @if($active)
                            <span class="absolute inset-x-4 -bottom-[21px] h-[3px] rounded-full bg-accent" aria-hidden="true"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('berita.index') }}" class="hidden rounded-md border border-line px-4 py-2 text-[13px] font-semibold text-primary transition-colors duration-150 hover:border-primary hover:bg-surface-low sm:inline-flex">
                    Lihat Berita
                </a>
                <button type="button"
                        class="inline-flex h-11 w-11 items-center justify-center rounded-md border border-line text-ink-muted transition hover:border-primary hover:text-primary lg:hidden"
                        @click="open = !open"
                        :aria-expanded="open.toString()"
                        aria-controls="menu-mobile"
                        aria-label="Buka menu navigasi">
                    <svg x-show="!open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                    <svg x-show="open" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div id="menu-mobile" class="border-t border-line/70 bg-white lg:hidden" x-show="open" x-cloak x-transition.origin.top.duration.150ms @click.outside="open = false">
        <nav class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-4 sm:px-6" aria-label="Navigasi mobile">
            @foreach ($navItems as $item)
                @php $active = request()->routeIs($item['pattern']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="rounded-md px-4 py-3 text-[15px] font-medium {{ $active ? 'bg-surface-low text-primary' : 'text-ink-muted hover:bg-surface-low hover:text-primary' }}"
                   @if($active) aria-current="page" @endif>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </div>
</header>
