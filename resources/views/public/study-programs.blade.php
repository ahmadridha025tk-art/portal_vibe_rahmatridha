<x-layouts.public title="Program Studi — Portal Poliban" active="program-studi">
    <section class="bg-light-surface-container-low border-b border-light-outline-variant py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col gap-4">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="font-label text-label-md hover:text-light-primary hover:underline">Beranda</a>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
                <span class="font-label text-label-md text-light-on-surface">Program Studi</span>
            </nav>

            <x-section-heading
                as="h1"
                eyebrow="Akademik & Kompetensi"
                title="Jurusan & Program Studi"
                description="Pilih jurusan untuk menelusuri program studi Diploma dan Sarjana Terapan di Politeknik Negeri Banjarmasin." />
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
        <div x-data="{ selected: 'Semua Jurusan' }" class="flex flex-col gap-8">
            <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter berdasarkan jurusan">
                @foreach (array_merge(['Semua Jurusan'], $departments) as $department)
                    <button type="button"
                            @click="selected = '{{ $department }}'"
                            :aria-pressed="selected === '{{ $department }}' ? 'true' : 'false'"
                            class="px-4 py-2 rounded-full font-label text-label-md transition-colors duration-state-change border"
                            x-bind:class="selected === '{{ $department }}'
                                ? 'bg-light-primary text-light-on-primary border-light-primary'
                                : 'bg-light-surface-container-lowest text-light-on-surface border-light-outline-variant hover:bg-light-surface-variant'">
                        {{ $department }}
                    </button>
                @endforeach
            </div>

            <p class="font-body text-body-md text-light-on-surface-variant">
                Menampilkan
                <span class="font-label text-label-md text-light-primary tabular-nums" x-text="selected === 'Semua Jurusan' ? '{{ count($programs) }} program studi' : 'program studi pada ' + selected"></span>.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @foreach ($programs as $program)
                    <article x-show="selected === 'Semua Jurusan' || selected === '{{ $program['department'] }}'"
                             x-cloak
                             class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-6 shadow-sm flex flex-col justify-between gap-4 h-full">
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">
                                    {{ $program['degree'] }}
                                </span>
                                <span class="font-mono text-mono-sm text-success">{{ $program['accreditation'] }}</span>
                            </div>
                            <h2 class="font-title text-title-lg text-light-on-surface">{{ $program['name'] }}</h2>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                {{ $program['description'] }}
                            </p>
                        </div>
                        <span class="font-label text-label-sm text-light-on-surface-variant pt-3 border-t border-light-outline-variant">
                            Jurusan {{ $program['department'] }}
                        </span>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
