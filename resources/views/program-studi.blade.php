<x-layouts.app title="Program Studi" metaDescription="Daftar program studi Politeknik Negeri Banjarmasin.">
    <section class="relative overflow-hidden bg-[#13284a] py-16 text-white sm:py-20">
        <div class="absolute inset-0 opacity-20" aria-hidden="true">
            <div class="absolute -right-16 -top-16 h-72 w-72 rounded-full bg-accent blur-3xl"></div>
        </div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="inline-flex items-center gap-3 text-[12px] font-semibold tracking-[0.2em] text-accent uppercase">
                <span class="h-px w-8 bg-accent" aria-hidden="true"></span>
                <span>Akademik</span>
            </p>
            <h1 class="mt-5 font-display text-[38px] font-semibold leading-tight tracking-tight sm:text-[48px]">Program Studi</h1>
            <p class="mt-5 max-w-2xl text-[16px] leading-8 text-white/80">Pilihan program studi vokasi yang dirancang untuk membekali mahasiswa dengan kompetensi aplikatif dan siap kerja.</p>
        </div>
    </section>

    <section class="bg-surface-low py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($programs as $prodi)
                    <article class="flex h-full flex-col rounded-2xl border border-line/80 bg-white p-7 shadow-[0_1px_2px_rgba(33,17,66,0.04)] transition hover:-translate-y-0.5 hover:shadow-[0_12px_28px_rgba(0,85,144,0.10)]">
                        <div class="flex items-start justify-between gap-4">
                            <span class="inline-flex rounded-md bg-primary px-3 py-1.5 text-[12px] font-bold tracking-wide text-white">{{ $prodi->level ?: 'Program' }}</span>
                            @if($prodi->accreditation)
                                <span class="rounded-full border border-accent/40 bg-accent/15 px-3 py-1 text-[11px] font-semibold text-accent-dark">Akreditasi {{ $prodi->accreditation }}</span>
                            @endif
                        </div>
                        <h2 class="mt-5 font-display text-[24px] font-semibold leading-snug text-ink">{{ $prodi->name }}</h2>
                        <p class="mt-3 flex-1 text-[14px] leading-7 text-ink-muted">{{ $prodi->description }}</p>
                        <div class="mt-6 flex items-center gap-2 border-t border-line/70 pt-4 text-[13px] font-medium text-primary">
                            <svg class="h-4 w-4 text-accent-dark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M12 6v6l4 2M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z"/></svg>
                            <span>Pendidikan vokasi berbasis kompetensi</span>
                        </div>
                    </article>
                @empty
                    <p class="text-ink-muted">Belum ada data program studi.</p>
                @endforelse
            </div>
        </div>
    </section>
</x-layouts.app>
