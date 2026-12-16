@props(['siteLinks' => []])

<footer class="bg-[#1a2742] text-white">
    <div class="border-t-4 border-accent"></div>
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-12 lg:px-8">
        <div class="lg:col-span-5">
            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-white/10 ring-1 ring-white/15">
                    <svg class="h-6 w-6 text-accent" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 3 3 8l9 5 9-5-9-5Z" fill="currentColor"/>
                        <path d="M7 10.5V14c0 .3.2.6.5.8 1.3.8 2.9 1.2 4.5 1.2s3.2-.4 4.5-1.2c.3-.2.5-.5.5-.8v-3.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                    </svg>
                </span>
                <div>
                    <p class="font-display text-[22px] font-semibold leading-tight">Poliban</p>
                    <p class="text-[11px] tracking-[0.16em] text-white/70 uppercase">Politeknik Negeri Banjarmasin</p>
                </div>
            </div>
            <p class="mt-5 max-w-md text-[14px] leading-7 text-white/78">
                Lembaga pendidikan vokasi negeri yang berkomitmen menghasilkan lulusan kompeten, berkarakter, dan siap bersaing di dunia industri.
            </p>
            <div class="mt-6 space-y-2 text-[14px] text-white/78">
                <p>Jl. Brigjen H. Hasan Basri, Kayu Tangi, Banjarmasin, Kalimantan Selatan 70123</p>
                <p>Telepon: (0511) 3305052</p>
                <p>Email: info@poliban.ac.id</p>
            </div>
        </div>

        <div class="lg:col-span-3">
            <h2 class="font-display text-[20px] font-semibold text-white">Menu</h2>
            <div class="mt-4 h-[3px] w-12 rounded-full bg-accent"></div>
            <ul class="mt-5 space-y-3 text-[14px] text-white/78">
                <li><a class="transition hover:text-accent" href="{{ route('home') }}">Beranda</a></li>
                <li><a class="transition hover:text-accent" href="{{ route('profil') }}">Profil</a></li>
                <li><a class="transition hover:text-accent" href="{{ route('program-studi') }}">Program Studi</a></li>
                <li><a class="transition hover:text-accent" href="{{ route('fasilitas') }}">Fasilitas</a></li>
                <li><a class="transition hover:text-accent" href="{{ route('berita.index') }}">Berita</a></li>
            </ul>
        </div>

        <div class="lg:col-span-4">
            <h2 class="font-display text-[20px] font-semibold text-white">Tautan Sistem Informasi</h2>
            <div class="mt-4 h-[3px] w-12 rounded-full bg-accent"></div>
            <ul class="mt-5 grid grid-cols-1 gap-3 text-[14px] text-white/78 sm:grid-cols-2">
                @foreach ($siteLinks as $link)
                    <li>
                        <a class="group inline-flex items-center gap-2 transition hover:text-accent" href="{{ $link['url'] }}">
                            <span class="h-1.5 w-1.5 rounded-full bg-accent/70 transition group-hover:bg-accent" aria-hidden="true"></span>
                            <span>{{ $link['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-5 text-[13px] text-white/60 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <p>&copy; {{ date('Y') }} Politeknik Negeri Banjarmasin. Hak cipta dilindungi.</p>
            <p>Portal Informasi Resmi Institusi</p>
        </div>
    </div>
</footer>
