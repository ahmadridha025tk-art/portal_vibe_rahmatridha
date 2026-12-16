<x-layouts.app :title="$post->title" :metaDescription="$post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 150)">
    <section class="bg-white py-10 sm:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-[13px] text-ink-muted">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="{{ route('home') }}" class="transition hover:text-primary">Beranda</a></li>
                    <li aria-hidden="true" class="text-line">/</li>
                    <li><a href="{{ route('berita.index') }}" class="transition hover:text-primary">Berita</a></li>
                    <li aria-hidden="true" class="text-line">/</li>
                    <li class="font-medium text-primary" aria-current="page">Detail</li>
                </ol>
            </nav>

            <div class="mt-8 grid gap-10 lg:grid-cols-12">
                <article class="lg:col-span-8">
                    <p class="inline-flex items-center rounded-full bg-primary/10 px-3 py-1 text-[11px] font-semibold tracking-wide text-primary">{{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita' }}</p>
                    <h1 class="mt-4 font-display text-[34px] font-semibold leading-tight tracking-tight text-ink sm:text-[44px]">{{ $post->title }}</h1>
                    <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 border-y border-line/70 py-4 text-[13px] text-ink-muted">
                        <span class="inline-flex items-center gap-2">
                            <svg class="h-4 w-4 text-accent-dark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" d="M8 2v3M16 2v3M3.5 9h17M5 5h14a1.5 1.5 0 0 1 1.5 1.5v12A1.5 1.5 0 0 1 19 20H5a1.5 1.5 0 0 1-1.5-1.5v-12A1.5 1.5 0 0 1 5 5Z"/></svg>
                            <time datetime="{{ optional($post->published_at)->toDateString() }}">{{ optional($post->published_at)->translatedFormat('d F Y') }}</time>
                        </span>
                        @if($post->user)
                        <span class="inline-flex items-center gap-2">
                            <svg class="h-4 w-4 text-accent-dark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 9a7 7 0 0 1 14 0"/></svg>
                            <span>{{ $post->user->name }}</span>
                        </span>
                        @endif
                    </div>

                    @if($post->image_url)
                    <div class="mt-8 overflow-hidden rounded-2xl border border-line/70">
                        <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="aspect-[16/9] w-full object-cover">
                    </div>
                    @endif

                    <div class="mt-8 space-y-5 text-[16px] leading-8 text-ink-muted">
                        @foreach (preg_split("/\n\s*\n/", trim((string) $post->content)) as $paragraph)
                            @if(trim($paragraph) !== '')
                                <p>{{ trim(strip_tags($paragraph)) }}</p>
                            @endif
                        @endforeach
                    </div>

                    <div class="mt-10 border-t border-line/70 pt-6">
                        <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 text-[14px] font-semibold text-primary transition hover:gap-3">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6 5-5-5 5-5"/></svg>
                            <span>Kembali ke daftar berita</span>
                        </a>
                    </div>
                </article>

                <aside class="lg:col-span-4">
                    <div class="rounded-2xl border border-line/80 bg-surface-low p-6">
                        <p class="font-display text-[24px] font-semibold text-ink">Berita Lainnya</p>
                        <div class="mt-6 space-y-5">
                            @forelse ($related as $item)
                                <a href="{{ route('berita.show', $item->slug) }}" class="group flex gap-4">
                                    <img src="{{ $item->image_url ?: 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=400&q=70' }}" alt="{{ $item->title }}" loading="lazy" class="h-20 w-24 shrink-0 rounded-lg object-cover bg-surface-low">
                                    <div>
                                        <p class="text-[11px] font-semibold tracking-wide text-accent-dark uppercase">{{ optional($item->published_at)->translatedFormat('d M Y') }}</p>
                                        <h2 class="mt-1 text-[14px] font-semibold leading-6 text-ink transition group-hover:text-primary">{{ $item->title }}</h2>
                                    </div>
                                </a>
                            @empty
                                <p class="text-sm text-ink-muted">Belum ada berita lain.</p>
                            @endforelse
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.app>

