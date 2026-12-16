@props(['post'])

<article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-line/80 bg-white shadow-[0_1px_2px_rgba(33,17,66,0.04)] transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_12px_28px_rgba(0,85,144,0.10)]">
    <a href="{{ route('berita.show', $post->slug) }}" class="relative block overflow-hidden bg-surface-low">
        <img src="{{ $post->image_url ?: 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80' }}" alt="{{ $post->title }}" loading="lazy"
             class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-[1.02]">
        <span class="absolute left-4 top-4 inline-flex rounded-full bg-white/95 px-3 py-1 text-[11px] font-semibold tracking-wide text-primary shadow-sm ring-1 ring-line/60">
            {{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita' }}
        </span>
    </a>
    <div class="flex flex-1 flex-col p-6">
        <div class="flex items-center gap-3 text-[12px] text-ink-muted">
            <span class="inline-flex items-center gap-1.5">
                <svg class="h-4 w-4 text-accent-dark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path stroke-linecap="round" d="M8 2v3M16 2v3M3.5 9h17M5 5h14a1.5 1.5 0 0 1 1.5 1.5v12A1.5 1.5 0 0 1 19 20H5a1.5 1.5 0 0 1-1.5-1.5v-12A1.5 1.5 0 0 1 5 5Z"/>
                </svg>
                <time datetime="{{ optional($post->published_at)->toDateString() }}">{{ optional($post->published_at)->translatedFormat('d M Y') }}</time>
            </span>
        </div>
        <h3 class="mt-3 font-display text-[22px] font-semibold leading-snug text-ink">
            <a href="{{ route('berita.show', $post->slug) }}" class="transition hover:text-primary">
                {{ $post->title }}
            </a>
        </h3>
        <p class="mt-3 text-[14px] leading-7 text-ink-muted">
            {{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}
        </p>
        <div class="mt-5 pt-2">
            <a href="{{ route('berita.show', $post->slug) }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-primary transition group-hover:gap-3">
                <span>Baca selengkapnya</span>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-5 5 5-5 5"/>
                </svg>
            </a>
        </div>
    </div>
</article>
