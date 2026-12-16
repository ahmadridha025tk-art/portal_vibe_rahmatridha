@props(['title' => 'Admin', 'heading' => 'Dashboard', 'subheading' => null])
@php
    $user = auth()->user();
    $nav = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'dashboard', 'admin' => false],
        ['label' => 'Hero Slider', 'route' => 'admin.hero-slides.index', 'icon' => 'view_carousel', 'admin' => true],
        ['label' => 'Sambutan & Visi-Misi', 'route' => 'admin.pages.index', 'icon' => 'description', 'admin' => true],
        ['label' => 'Berita & Pengumuman', 'route' => 'admin.posts.index', 'icon' => 'newspaper', 'admin' => false],
        ['label' => 'Program Studi', 'route' => 'admin.study-programs.index', 'icon' => 'school', 'admin' => true],
        ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'icon' => 'apartment', 'admin' => true],
        ['label' => 'Prestasi & Karya', 'route' => 'admin.achievements.index', 'icon' => 'emoji_events', 'admin' => true],
        ['label' => 'Testimoni', 'route' => 'admin.testimonials.index', 'icon' => 'format_quote', 'admin' => true],
        ['label' => 'Tautan', 'route' => 'admin.site-links.index', 'icon' => 'link', 'admin' => true],
        ['label' => 'Pengguna', 'route' => 'admin.users.index', 'icon' => 'group', 'admin' => true],
    ];
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - Admin Poliban</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,600;6..96,700&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,300..600,0,0" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-light-surface text-light-on-surface font-body antialiased" x-data="{ openSidebar: false }">
    <div class="min-h-screen lg:flex">
        <aside class="hidden lg:flex lg:w-64 lg:flex-col lg:shrink-0 bg-light-primary text-light-on-primary min-h-screen">
            <div class="px-5 py-5 border-b border-white/15">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-md bg-white/10 flex items-center justify-center">
                        <span class="material-symbols-outlined" aria-hidden="true">account_balance</span>
                    </div>
                    <div>
                        <p class="font-title text-title-md leading-tight">Portal Poliban</p>
                        <p class="text-[11px] text-white/75">Panel Administrasi</p>
                    </div>
                </a>
            </div>
            <nav class="flex-1 px-3 py-4 space-y-1" aria-label="Navigasi admin">
                @foreach ($nav as $item)
                    @continue($item['admin'] && ! $user?->isAdmin())
                    @php $active = request()->routeIs($item['route']) || request()->routeIs(str_replace('.index', '.*', $item['route'])); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-md text-sm font-medium transition {{ $active ? 'bg-accent text-[#291800]' : 'text-white/90 hover:bg-white/10' }}">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
            <div class="px-4 py-4 border-t border-white/15">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-9 h-9 rounded-full bg-white/15 flex items-center justify-center text-sm font-semibold">{{ mb_substr($user->name ?? 'A', 0, 1) }}</div>
                    <div class="min-w-0">
                        <p class="text-sm font-medium truncate">{{ $user->name }}</p>
                        <p class="text-[11px] text-white/70 capitalize">{{ $user->role }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-md border border-white/25 px-3 py-2 text-sm hover:bg-white/10">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0">
            <header class="sticky top-0 z-20 bg-light-surface-container-lowest border-b border-light-outline-variant">
                <div class="px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <button type="button" class="lg:hidden inline-flex w-10 h-10 items-center justify-center rounded-md border border-light-outline-variant" @click="openSidebar = !openSidebar" aria-label="Menu">
                            <span class="material-symbols-outlined" aria-hidden="true">menu</span>
                        </button>
                        <div>
                            <p class="font-headline text-[24px] sm:text-[28px] font-semibold text-light-on-surface leading-tight">{{ $heading }}</p>
                            @if($subheading)<p class="text-sm text-light-on-surface-variant">{{ $subheading }}</p>@endif
                        </div>
                    </div>
                    <a href="{{ route('home') }}" class="hidden sm:inline-flex items-center gap-2 text-sm font-medium text-light-primary hover:underline">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                        <span>Lihat Situs</span>
                    </a>
                </div>
                <div x-show="openSidebar" x-cloak class="lg:hidden border-t border-light-outline-variant bg-light-surface-container-lowest px-4 py-3">
                    <nav class="grid gap-1">
                        @foreach ($nav as $item)
                            @continue($item['admin'] && ! $user?->isAdmin())
                            <a href="{{ route($item['route']) }}" class="px-3 py-2 rounded-md text-sm {{ request()->routeIs(str_replace('.index','.*',$item['route'])) ? 'bg-light-primary text-white' : 'text-light-on-surface hover:bg-light-surface-container-low' }}">{{ $item['label'] }}</a>
                        @endforeach
                        <form method="POST" action="{{ route('logout') }}" class="pt-2">@csrf<button class="px-3 py-2 text-sm text-red-700">Keluar</button></form>
                    </nav>
                </div>
            </header>

            <main class="px-4 sm:px-6 py-6">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
