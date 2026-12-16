<x-layouts.app title="Fasilitas" metaDescription="Fasilitas kampus Politeknik Negeri Banjarmasin.">
    <section class="relative overflow-hidden bg-[#13284a] py-16 text-white sm:py-20">
        <div class="absolute inset-0 opacity-20" aria-hidden="true">
            <div class="absolute -right-16 -top-16 h-72 w-72 rounded-full bg-accent blur-3xl"></div>
        </div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="inline-flex items-center gap-3 text-[12px] font-semibold tracking-[0.2em] text-accent uppercase">
                <span class="h-px w-8 bg-accent" aria-hidden="true"></span>
                <span>Kampus</span>
            </p>
            <h1 class="mt-5 font-display text-[38px] font-semibold leading-tight tracking-tight sm:text-[48px]">Fasilitas Kampus</h1>
            <p class="mt-5 max-w-2xl text-[16px] leading-8 text-white/80">Sarana pembelajaran modern yang mendukung kegiatan akademik, praktik, dan pengembangan diri mahasiswa.</p>
        </div>
    </section>

    <section class="bg-surface-low py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-8 md:grid-cols-2">
                @forelse ($facilities as $item)
                    <article class="group overflow-hidden rounded-2xl border border-line/80 bg-white shadow-[0_1px_2px_rgba(33,17,66,0.04)]">
                        <div class="overflow-hidden bg-surface-low">
                            <img src="{{ $item->image_url ?: 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1200&q=80' }}" alt="{{ $item->name }}" loading="lazy" class="aspect-[16/9] w-full object-cover transition duration-500 group-hover:scale-[1.02]">
                        </div>
                        <div class="p-7">
                            <div class="mb-3 h-1 w-10 rounded-full bg-accent"></div>
                            <h2 class="font-display text-[26px] font-semibold text-ink">{{ $item->name }}</h2>
                            <p class="mt-3 text-[15px] leading-8 text-ink-muted">{{ $item->description }}</p>
                        </div>
                    </article>
                @empty
                    <p class="text-ink-muted">Belum ada data fasilitas.</p>
                @endforelse
            </div>
        </div>
    </section>
</x-layouts.app>
