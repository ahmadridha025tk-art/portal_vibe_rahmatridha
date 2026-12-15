@php
    $links = $siteLinks ?? [];
@endphp

<footer id="tautan-si" class="bg-light-inverse-surface text-light-inverse-on-surface">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
            <div class="md:col-span-5 flex flex-col gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">account_balance</span>
                    </div>
                    <span class="font-title text-title-lg">Politeknik Negeri Banjarmasin</span>
                </div>
                <p class="font-body text-body-md text-light-inverse-on-surface max-w-prose">
                    Jl. Brigjen H. Hasan Basri, Pangeran, Kec. Banjarmasin Utara, Kota Banjarmasin, Kalimantan Selatan 70123.
                </p>
                <p class="font-mono text-mono-sm text-light-inverse-on-surface">
                    Telp: (0511) 3305052 • Email: info@poliban.ac.id
                </p>
            </div>

            <div class="md:col-span-4 flex flex-col gap-3">
                <h2 class="font-title text-title-md">Tautan Sistem Informasi</h2>
                <ul class="grid grid-cols-2 gap-2">
                    @foreach ($links as $link)
                        <li>
                            <a href="{{ $link['url'] }}" class="font-body text-body-md hover:underline">
                                {{ $link['name'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="md:col-span-3 flex flex-col gap-3">
                <h2 class="font-title text-title-md">Navigasi Portal</h2>
                <ul class="flex flex-col gap-2">
                    <li><a href="{{ route('profil') }}" class="font-body text-body-md hover:underline">Profil &amp; Visi-Misi</a></li>
                    <li><a href="{{ route('program-studi') }}" class="font-body text-body-md hover:underline">Program Studi</a></li>
                    <li><a href="{{ route('fasilitas') }}" class="font-body text-body-md hover:underline">Fasilitas Kampus</a></li>
                    <li><a href="{{ route('prestasi') }}" class="font-body text-body-md hover:underline">Prestasi &amp; Karya</a></li>
                    <li><a href="{{ route('berita.index') }}" class="font-body text-body-md hover:underline">Berita &amp; Pengumuman</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-light-outline flex flex-col sm:flex-row items-center justify-between gap-4">
            <span class="font-body text-body-sm">© 2026 Politeknik Negeri Banjarmasin. Hak cipta dilindungi.</span>
            <span class="font-label text-label-sm">Portal Informasi Publik &amp; CMS Institusi</span>
        </div>
    </div>
</footer>
