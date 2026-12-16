<x-layouts.app title="Prestasi & Karya" metaDescription="Prestasi dan karya mahasiswa Politeknik Negeri Banjarmasin.">
    <section class="relative overflow-hidden bg-[#13284a] py-16 text-white sm:py-20">
        <div class="absolute inset-0 opacity-20" aria-hidden="true">
            <div class="absolute -right-16 -top-16 h-72 w-72 rounded-full bg-accent blur-3xl"></div>
        </div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="inline-flex items-center gap-3 text-[12px] font-semibold tracking-[0.2em] text-accent uppercase">
                <span class="h-px w-8 bg-accent" aria-hidden="true"></span>
                <span>Kemahasiswaan</span>
            </p>
            <h1 class="mt-5 font-display text-[38px] font-semibold leading-tight tracking-tight sm:text-[48px]">Prestasi &amp; Karya Mahasiswa</h1>
            <p class="mt-5 max-w-2xl text-[16px] leading-8 text-white/80">Capaian mahasiswa Politeknik Negeri Banjarmasin dalam kompetisi dan karya inovatif di berbagai tingkat.</p>
        </div>
    </section>

    <section class="bg-surface-low py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('prestasi') }}" class="mb-8 grid gap-3 rounded-2xl border border-line/80 bg-white p-4 shadow-sm md:grid-cols-4">
                <div>
                    <label for="tahun" class="mb-1 block text-xs font-semibold text-ink-muted">Tahun</label>
                    <select id="tahun" name="tahun" class="w-full rounded-md border border-line px-3 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <option value="">Semua Tahun</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" @selected((string)$selectedYear === (string)$year)>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="tingkat" class="mb-1 block text-xs font-semibold text-ink-muted">Tingkat</label>
                    <select id="tingkat" name="tingkat" class="w-full rounded-md border border-line px-3 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <option value="">Semua Tingkat</option>
                        @foreach($levels as $level)
                            <option value="{{ $level }}" @selected((string)$selectedLevel === (string)$level)>{{ $level }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="jenis" class="mb-1 block text-xs font-semibold text-ink-muted">Jenis</label>
                    <select id="jenis" name="jenis" class="w-full rounded-md border border-line px-3 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <option value="">Semua Jenis</option>
                        <option value="prestasi" @selected($selectedType === 'prestasi')>Prestasi</option>
                        <option value="karya" @selected($selectedType === 'karya')>Karya</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button class="inline-flex w-full items-center justify-center rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-dark">Filter</button>
                    <a href="{{ route('prestasi') }}" class="inline-flex items-center justify-center rounded-md border border-line px-4 py-2.5 text-sm font-semibold text-ink-muted hover:bg-surface-low">Reset</a>
                </div>
            </form>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($achievements as $item)
                    <article class="overflow-hidden rounded-2xl border border-line/80 bg-white shadow-[0_1px_2px_rgba(33,17,66,0.04)]">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy" class="aspect-[16/10] w-full object-cover bg-surface-low">
                        @endif
                        <div class="p-6">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap gap-2">
                                    <span class="inline-flex rounded-full bg-accent/20 px-3 py-1 text-[11px] font-semibold text-accent-dark">{{ $item->level ?: 'Umum' }}</span>
                                    <span class="inline-flex rounded-full bg-primary/10 px-3 py-1 text-[11px] font-semibold text-primary">{{ $item->type === 'karya' ? 'Karya' : 'Prestasi' }}</span>
                                </div>
                                <span class="font-mono text-[12px] text-ink-muted tabular-nums">{{ $item->year }}</span>
                            </div>
                            <h2 class="mt-4 font-display text-[22px] font-semibold leading-snug text-ink">{{ $item->title }}</h2>
                            <p class="mt-3 text-[14px] leading-7 text-ink-muted">{{ $item->description }}</p>
                            <div class="mt-5 border-t border-line/70 pt-4">
                                <p class="text-[13px] font-semibold text-ink">{{ $item->student_name }}</p>
                                <p class="text-[12px] text-ink-muted">{{ $item->studyProgram?->name ?: 'Politeknik Negeri Banjarmasin' }}</p>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-2 xl:col-span-3 rounded-2xl border border-line/80 bg-white p-10 text-center">
                        <p class="font-display text-[24px] font-semibold text-ink">Data tidak ditemukan</p>
                        <p class="mt-2 text-sm text-ink-muted">Coba ubah filter tahun, tingkat, atau jenis.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">{{ $achievements->links() }}</div>
        </div>
    </section>
</x-layouts.app>
