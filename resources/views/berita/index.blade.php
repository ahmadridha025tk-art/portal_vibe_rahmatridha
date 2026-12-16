<x-layouts.app title="Berita & Pengumuman" metaDescription="Berita dan pengumuman terbaru Politeknik Negeri Banjarmasin.">
    <section class="relative overflow-hidden bg-[#13284a] py-16 text-white sm:py-20">
        <div class="absolute inset-0 opacity-20" aria-hidden="true">
            <div class="absolute -right-16 -top-16 h-72 w-72 rounded-full bg-accent blur-3xl"></div>
        </div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="inline-flex items-center gap-3 text-[12px] font-semibold tracking-[0.2em] text-accent uppercase">
                <span class="h-px w-8 bg-accent" aria-hidden="true"></span>
                <span>Informasi</span>
            </p>
            <h1 class="mt-5 font-display text-[38px] font-semibold leading-tight tracking-tight sm:text-[48px]">Berita &amp; Pengumuman</h1>
            <p class="mt-5 max-w-2xl text-[16px] leading-8 text-white/80">Ikuti kabar terbaru seputar kegiatan, prestasi, dan pengumuman resmi Politeknik Negeri Banjarmasin.</p>
        </div>
    </section>

    <section class="bg-surface-low py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <form method="GET" action="{{ route('berita.index') }}" class="mb-8 flex flex-col gap-3 rounded-2xl border border-line/80 bg-white p-4 shadow-sm sm:flex-row">
                        <label class="sr-only" for="q">Cari berita</label>
                        <input id="q" type="search" name="q" value="{{ $search }}" placeholder="Cari berita atau pengumuman..." class="w-full rounded-md border border-line px-4 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <button class="inline-flex items-center justify-center rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-dark">Cari</button>
                        @if($search !== '')
                            <a href="{{ route('berita.index') }}" class="inline-flex items-center justify-center rounded-md border border-line px-5 py-2.5 text-sm font-semibold text-ink-muted hover:bg-surface-low">Reset</a>
                        @endif
                    </form>

                    <div class="grid gap-6 md:grid-cols-2">
                        @forelse ($posts as $item)
                            <x-news-card :post="$item" />
                        @empty
                            <div class="md:col-span-2 rounded-2xl border border-line/80 bg-white p-10 text-center">
                                <p class="font-display text-[24px] font-semibold text-ink">Belum ada berita ditemukan</p>
                                <p class="mt-2 text-sm text-ink-muted">Coba kata kunci lain atau lihat kembali nanti.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-8">{{ $posts->links() }}</div>
                </div>

                <aside class="lg:col-span-4">
                    <div class="rounded-2xl border border-line/80 bg-white p-6 shadow-[0_1px_2px_rgba(33,17,66,0.04)]">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-accent/20 text-accent-dark">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M12 8v5l3 2M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z"/></svg>
                            </span>
                            <div>
                                <p class="font-display text-[22px] font-semibold text-ink">Pengumuman</p>
                                <p class="text-[13px] text-ink-muted">Informasi penting untuk civitas akademika</p>
                            </div>
                        </div>
                        <div class="mt-6 space-y-5">
                            @forelse ($announcements as $item)
                                <a href="{{ route('berita.show', $item->slug) }}" class="block border-b border-line/70 pb-5 last:border-0 last:pb-0 group">
                                    <p class="text-[12px] font-semibold tracking-wide text-accent-dark uppercase">{{ optional($item->published_at)->translatedFormat('d M Y') }}</p>
                                    <h3 class="mt-2 text-[15px] font-semibold leading-7 text-ink group-hover:text-primary">{{ $item->title }}</h3>
                                    @if($item->excerpt)<p class="mt-1.5 text-[13px] leading-6 text-ink-muted line-clamp-2">{{ $item->excerpt }}</p>@endif
                                </a>
                            @empty
                                <p class="text-sm text-ink-muted">Belum ada pengumuman.</p>
                            @endforelse
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.app>
