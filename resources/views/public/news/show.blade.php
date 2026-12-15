<x-layouts.public :title="$post['title'].' — Portal Poliban'" active="berita">
    <section class="bg-light-surface-container-low border-b border-light-outline-variant py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col gap-3">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="font-label text-label-md hover:text-light-primary hover:underline">Beranda</a>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
                <a href="{{ route('berita.index') }}" class="font-label text-label-md hover:text-light-primary hover:underline">Berita</a>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
                <span class="font-label text-label-md text-light-on-surface line-clamp-1">{{ $post['category'] }}</span>
            </nav>

            <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-light-primary hover:underline self-start">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Berita</span>
            </a>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <article class="lg:col-span-8 bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-6 sm:p-8 shadow-sm flex flex-col gap-6">
                <header class="flex flex-col gap-3">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                            <span class="font-label text-label-md">{{ $post['category'] }}</span>
                        </span>
                        <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $post['date'] }}</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Oleh {{ $post['author'] }}</span>
                    </div>

                    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
                        {{ $post['title'] }}
                    </h1>
                </header>

                <figure class="flex flex-col gap-2">
                    <div class="aspect-video w-full rounded-md overflow-hidden bg-light-surface-variant">
                        <img src="{{ $post['image'] }}" alt="{{ $post['alt'] }}" class="w-full h-full object-cover">
                    </div>
                    <figcaption class="font-body text-body-sm text-light-on-surface-variant">
                        {{ $post['caption'] }}
                    </figcaption>
                </figure>

                <div class="flex flex-col gap-4 max-w-prose">
                    @foreach ($post['body'] as $paragraph)
                        <p class="font-body text-body-lg text-light-on-surface text-pretty">{{ $paragraph }}</p>

                        @if ($loop->iteration === 2 && $post['quote'] !== '')
                            <blockquote class="bg-light-surface-container-low border-l-4 border-light-primary rounded-r-md p-4">
                                <p class="font-body text-body-md text-light-on-surface text-pretty">
                                    “{{ $post['quote'] }}”
                                </p>
                            </blockquote>
                        @endif
                    @endforeach
                </div>

                <footer class="pt-4 border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-label text-label-sm text-light-on-surface-variant">Topik:</span>
                        @foreach ($post['tags'] as $tag)
                            <span class="px-2.5 py-1 rounded-full bg-light-surface-container text-light-on-surface font-label text-label-sm">{{ $tag }}</span>
                        @endforeach
                    </div>

                    <a href="{{ route('berita.index') }}"
                       class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-md bg-light-surface-container-lowest text-light-primary border border-light-outline-variant hover:bg-light-surface-variant transition-colors duration-state-change">
                        <span class="font-label text-label-lg">Semua Berita</span>
                    </a>
                </footer>
            </article>

            <aside class="lg:col-span-4 flex flex-col gap-5">
                <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-5 shadow-sm flex flex-col gap-4">
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-light-outline-variant">
                        <h2 class="font-title text-title-lg text-light-on-surface">Berita Terkait</h2>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-primary border border-light-outline-variant tabular-nums">
                            <span class="font-label text-label-md">{{ count($related) }} Artikel</span>
                        </span>
                    </div>

                    <div class="flex flex-col divide-y divide-light-outline-variant">
                        @foreach ($related as $item)
                            <a href="{{ route('berita.show', $item['slug']) }}" class="py-3.5 first:pt-0 last:pb-0 flex gap-3 items-start group">
                                <img src="{{ $item['image'] }}"
                                     alt="{{ $item['alt'] }}"
                                     loading="lazy"
                                     class="w-20 h-14 rounded-md object-cover shrink-0 bg-light-surface-variant">
                                <div class="flex flex-col gap-1">
                                    <span class="font-label text-label-sm text-light-on-surface-variant">
                                        {{ strtoupper($item['category']) }} • {{ $item['short_date'] }}
                                    </span>
                                    <span class="font-title text-title-md text-light-on-surface group-hover:text-light-primary transition-colors duration-state-change text-balance">
                                        {{ $item['title'] }}
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="pt-3 border-t border-light-outline-variant">
                        <form action="{{ route('berita.index') }}" method="GET" role="search" class="flex items-center gap-2">
                            <input type="search"
                                   name="q"
                                   aria-label="Cari berita lain"
                                   placeholder="Cari berita lain..."
                                   class="w-full rounded-md border border-light-outline-variant px-3 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0">
                            <button type="submit"
                                    aria-label="Cari berita"
                                    class="inline-flex items-center justify-center w-10 h-10 rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change shrink-0">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.public>
