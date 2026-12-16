<x-layouts.app title="Profil" metaDescription="Profil, visi, dan misi Politeknik Negeri Banjarmasin.">
    <section class="relative overflow-hidden bg-[#13284a] py-16 text-white sm:py-20">
        <div class="absolute inset-0 opacity-20" aria-hidden="true">
            <div class="absolute -right-16 -top-16 h-72 w-72 rounded-full bg-accent blur-3xl"></div>
            <div class="absolute bottom-0 left-0 h-56 w-56 rounded-full bg-white blur-3xl"></div>
        </div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="inline-flex items-center gap-3 text-[12px] font-semibold tracking-[0.2em] text-accent uppercase">
                <span class="h-px w-8 bg-accent" aria-hidden="true"></span>
                <span>Tentang Kami</span>
            </p>
            <h1 class="mt-5 max-w-3xl font-display text-[38px] font-semibold leading-tight tracking-tight sm:text-[48px]">Profil Politeknik Negeri Banjarmasin</h1>
            <p class="mt-5 max-w-2xl text-[16px] leading-8 text-white/80">Mengenal lebih dekat identitas, arah, dan komitmen Poliban dalam menyelenggarakan pendidikan vokasi yang unggul.</p>
        </div>
    </section>

    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:items-start lg:px-8">
            <div class="lg:col-span-5">
                <img src="{{ $sambutan?->image_url ?: 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=800&q=80' }}" alt="Pimpinan Politeknik Negeri Banjarmasin" class="aspect-[4/5] w-full rounded-2xl object-cover shadow-[0_16px_40px_rgba(33,17,66,0.10)]" loading="lazy">
                <div class="mt-5 rounded-xl border border-line/80 bg-surface-low p-5">
                    <p class="font-display text-[20px] font-semibold text-ink">Pimpinan Politeknik Negeri Banjarmasin</p>
                    <p class="mt-1 text-[14px] text-primary">Politeknik Negeri Banjarmasin</p>
                </div>
            </div>
            <div class="lg:col-span-7">
                <x-section-heading label="Profil Singkat" :title="$sambutan?->title ?: 'Sambutan Pimpinan'" />
                <div class="mt-6 space-y-5 text-[15px] leading-8 text-ink-muted">
                    @foreach (preg_split("/\n\s*\n/", trim(strip_tags((string) ($sambutan?->content ?? '')))) as $paragraph)
                        @if(trim($paragraph) !== '')
                            <p>{{ trim($paragraph) }}</p>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="bg-surface-low py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading label="Arah Institusi" :title="$visiMisi?->title ?: 'Visi dan Misi'" subtitle="Landasan arah pengembangan Poliban dalam memberikan pendidikan vokasi terbaik." align="center" />
            @php
                $content = trim(strip_tags((string) ($visiMisi?->content ?? ''), "\n"));
                $content = preg_replace("/[ \t]+/", ' ', $content);
                $visi = trim($content);
                $misi = [];
                if (preg_match('/Visi\s*:?\s*(.*?)\s*Misi\s*:?\s*(.*)$/is', $content, $m)) {
                    $visi = trim($m[1]);
                    $misi = preg_split('/\r?\n+/', trim($m[2]));
                } else {
                    $misi = preg_split('/\r?\n+/', $content);
                    $visi = array_shift($misi) ?? $visi;
                }
                $misi = array_values(array_filter(array_map(fn($line) => trim(preg_replace('/^\d+[\).\-\s]+/', '', trim($line))), $misi), fn($line) => $line !== ''));
            @endphp
            <div class="mt-10 grid gap-6 lg:grid-cols-5">
                <div class="rounded-2xl border border-line/80 bg-primary p-8 text-white lg:col-span-2">
                    <p class="text-[12px] font-semibold tracking-[0.18em] text-accent uppercase">Visi</p>
                    <p class="mt-5 font-display text-[28px] font-semibold leading-snug">{{ $visi ?: 'Menjadi politeknik negeri yang unggul dan berdaya saing.' }}</p>
                </div>
                <div class="rounded-2xl border border-line/80 bg-white p-8 lg:col-span-3">
                    <p class="text-[12px] font-semibold tracking-[0.18em] text-primary uppercase">Misi</p>
                    <ul class="mt-6 space-y-4">
                        @forelse ($misi as $index => $item)
                            <li class="flex gap-4 text-[15px] leading-7 text-ink-muted">
                                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-accent/25 font-mono text-[12px] font-medium text-accent-dark">{{ $index + 1 }}</span>
                                <span>{{ $item }}</span>
                            </li>
                        @empty
                            <li class="text-[15px] leading-7 text-ink-muted">Misi belum diisi.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
