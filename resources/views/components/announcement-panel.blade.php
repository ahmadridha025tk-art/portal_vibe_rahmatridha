@props(['announcements' => []])

<aside class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-5 flex flex-col justify-between gap-4">
    <div class="flex flex-col gap-4">
        <div class="flex items-center justify-between gap-2 pb-3 border-b border-light-outline-variant">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-light-secondary text-title-lg" aria-hidden="true">campaign</span>
                <h2 class="font-title text-title-lg text-light-on-surface">Pengumuman</h2>
            </div>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-primary border border-light-outline-variant tabular-nums">
                <span class="font-label text-label-md">{{ count($announcements) }} Terbaru</span>
            </span>
        </div>

        <ul class="flex flex-col divide-y divide-light-outline-variant">
            @foreach ($announcements as $announcement)
                <li class="py-3 {{ $loop->first ? 'first:pt-0' : '' }} {{ $loop->last ? 'last:pb-0' : '' }}">
                    <a href="{{ $announcement['url'] }}" class="group flex flex-col gap-1">
                        <span class="font-mono text-mono-sm {{ $loop->first ? 'text-light-secondary' : 'text-light-on-surface-variant' }} tabular-nums">
                            {{ $announcement['date'] }}
                        </span>
                        <span class="font-title text-title-md text-light-on-surface group-hover:text-light-primary transition-colors duration-state-change">
                            {{ $announcement['title'] }}
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <a href="{{ route('berita.index') }}" class="pt-3 border-t border-light-outline-variant inline-flex items-center justify-between text-light-primary hover:underline">
        <span class="font-label text-label-lg">Lihat Semua Pengumuman</span>
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
    </a>
</aside>
