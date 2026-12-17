@props(['slides' => []])

@php
    $slideCount = max(count($slides), 1);
@endphp

<div x-data="heroSlider({{ $slideCount }})"
     class="relative rounded-lg overflow-hidden border border-light-outline-variant bg-light-inverse-surface min-h-[380px] sm:min-h-[440px] flex flex-col justify-end"
     role="region"
     aria-label="Sorotan utama Poliban">
    @foreach ($slides as $index => $slide)
        @php $headingTag = $loop->first ? 'h1' : 'h2'; @endphp

        <div x-show="active === {{ $index }}"
             x-cloak
             x-transition:enter="transition ease-surface-enter duration-surface-enter"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-surface-exit duration-surface-exit"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="absolute inset-0 flex flex-col justify-end"
             style="display: {{ $loop->first ? 'flex' : 'none' }};"
             :aria-hidden="active !== {{ $index }}">
            <img src="{{ $slide['image'] }}"
                 alt="{{ $slide['alt'] }}"
                 class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-light-inverse-surface via-light-inverse-surface/90 to-light-inverse-surface/40"></div>

            <div class="relative z-10 p-6 sm:p-8 max-w-2xl flex flex-col gap-3">
                <span class="self-start inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                    <span class="font-label text-label-md">{{ $slide['badge'] }}</span>
                </span>

                <{{ $headingTag }} class="font-display text-display-lg-mobile md:text-display-lg text-light-inverse-on-surface text-balance">
                    {{ $slide['title'] }}
                </{{ $headingTag }}>

                <p class="font-body text-body-lg text-light-inverse-on-surface text-pretty max-w-prose">
                    {{ $slide['description'] }}
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <a href="{{ $slide['primary_url'] }}"
                       class="inline-flex items-center justify-center px-5 py-2.5 rounded-md bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">
                        <span class="font-label text-label-lg">{{ $slide['primary_label'] }}</span>
                    </a>

                    @if ($slide['secondary_url'] !== '')
                        <a href="{{ $slide['secondary_url'] }}"
                           class="inline-flex items-center justify-center px-5 py-2.5 rounded-md bg-light-surface-container-lowest text-light-primary border border-light-outline-variant hover:bg-light-surface-variant transition-colors duration-state-change">
                            <span class="font-label text-label-lg">{{ $slide['secondary_label'] }}</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endforeach

    <div class="absolute top-4 right-4 z-20 flex items-center gap-2">
        <button type="button"
                @click="previous()"
                aria-label="Slide sebelumnya"
                class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:bg-light-surface-variant transition-colors duration-state-change">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
        </button>
        <button type="button"
                @click="next()"
                aria-label="Slide berikutnya"
                class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:bg-light-surface-variant transition-colors duration-state-change">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
        </button>
    </div>

    <div class="absolute bottom-4 right-4 z-20 flex items-center gap-1.5">
        @foreach ($slides as $index => $slide)
            <button type="button"
                    @click="go({{ $index }})"
                    :aria-label="'Tampilkan slide ' + {{ $index + 1 }}"
                    :aria-current="active === {{ $index }} ? 'true' : 'false'"
                    class="w-2.5 h-2.5 rounded-full border border-light-outline-variant transition-colors duration-state-change"
                    :class="active === {{ $index }} ? 'bg-light-primary' : 'bg-light-surface-container-lowest'"></button>
        @endforeach
    </div>
</div>

