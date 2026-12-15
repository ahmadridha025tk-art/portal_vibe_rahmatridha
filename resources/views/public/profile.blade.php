<x-layouts.public title="Profil & Visi-Misi — Portal Poliban" active="profil">
    <section id="visi-misi" class="bg-light-surface-container-low border-b border-light-outline-variant py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col gap-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="font-label text-label-md hover:text-light-primary hover:underline">Beranda</a>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
                <span class="font-label text-label-md text-light-on-surface">Profil &amp; Visi-Misi</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 flex flex-col gap-4">
                    <span class="font-label text-label-md text-light-primary">{{ $profile['eyebrow'] }}</span>
                    <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface text-balance">
                        {{ $profile['title'] }}
                    </h1>
                    <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-prose">
                        {{ $profile['description'] }}
                    </p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('program-studi') }}"
                           class="inline-flex items-center justify-center px-5 py-2.5 rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">
                            <span class="font-label text-label-lg">Lihat Program Studi</span>
                        </a>
                        <a href="{{ route('fasilitas') }}"
                           class="inline-flex items-center justify-center px-5 py-2.5 rounded-md bg-light-surface-container-lowest text-light-primary border border-light-outline-variant hover:bg-light-surface-variant transition-colors duration-state-change">
                            <span class="font-label text-label-lg">Kenali Fasilitas</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="aspect-video rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-variant shadow-sm">
                        <img src="{{ $profile['image'] }}"
                             alt="{{ $profile['alt'] }}"
                             class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
                @foreach ($profile['facts'] as $fact)
                    <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant px-4 py-3 flex flex-col">
                        <span class="font-title text-title-lg text-light-primary tabular-nums">{{ $fact['value'] }}</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $fact['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
        <x-section-heading
            eyebrow="Visi & Misi Institusi"
            title="Arah Pembangunan Poliban" />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <article class="lg:col-span-5 bg-light-primary text-light-on-primary rounded-lg p-6 sm:p-8 flex flex-col justify-between gap-4">
                <div class="flex flex-col gap-3">
                    <span class="self-start inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md">
                        Visi Institusi
                    </span>
                    <h2 class="font-headline text-headline-md text-light-on-primary text-balance">
                        {{ $profile['vision'] }}
                    </h2>
                </div>
                <p class="font-body text-body-md text-light-on-primary-container text-pretty">
                    {{ $profile['vision_note'] }}
                </p>
            </article>

            <article class="lg:col-span-7 bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-6 sm:p-8 flex flex-col gap-4">
                <span class="self-start inline-flex items-center px-3 py-1 rounded-full bg-light-surface-container text-light-primary font-label text-label-md">
                    Misi Utama
                </span>
                <ol class="flex flex-col gap-3">
                    @foreach ($profile['mission'] as $mission)
                        <li class="flex items-start gap-3">
                            <span class="font-mono text-mono-sm px-2 py-0.5 rounded-md bg-light-surface-container text-light-primary shrink-0 tabular-nums">
                                {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <p class="font-body text-body-md text-light-on-surface text-pretty">{{ $mission }}</p>
                        </li>
                    @endforeach
                </ol>
            </article>
        </div>
    </section>
</x-layouts.public>
