<x-layouts.public title="Fasilitas Kampus — Portal Poliban" active="fasilitas">
    <section class="bg-light-surface-container-low border-b border-light-outline-variant py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col gap-4">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="font-label text-label-md hover:text-light-primary hover:underline">Beranda</a>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
                <span class="font-label text-label-md text-light-on-surface">Fasilitas Kampus</span>
            </nav>

            <x-section-heading
                as="h1"
                eyebrow="Sarana & Prasarana"
                title="Fasilitas Pendukung Pembelajaran"
                description="Lingkungan kampus yang mendukung praktik, riset terapan, dan kegiatan kemahasiswaan Politeknik Negeri Banjarmasin." />
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
            @foreach ($facilities as $facility)
                <article class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant overflow-hidden shadow-sm flex flex-col h-full">
                    <div class="aspect-video w-full bg-light-surface-variant overflow-hidden">
                        <img src="{{ $facility['image'] }}"
                             alt="{{ $facility['alt'] }}"
                             loading="lazy"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-5 flex flex-col gap-2 flex-1">
                        <span class="font-label text-label-sm text-light-secondary">{{ strtoupper($facility['category']) }}</span>
                        <h2 class="font-title text-title-lg text-light-on-surface text-balance">{{ $facility['name'] }}</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                            {{ $facility['description'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</x-layouts.public>
