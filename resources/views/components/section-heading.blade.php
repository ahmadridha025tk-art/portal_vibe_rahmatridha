@props([
    'as' => 'h2',
    'eyebrow' => '',
    'title' => '',
    'description' => '',
    'actionLabel' => '',
    'actionUrl' => '#',
])

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
    <div class="flex flex-col gap-1">
        @if ($eyebrow !== '')
            <span class="font-label text-label-md text-light-primary">{{ $eyebrow }}</span>
        @endif

        <{{ $as }} class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
            {{ $title }}
        </{{ $as }}>

        @if ($description !== '')
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-prose">
                {{ $description }}
            </p>
        @endif
    </div>

    @if ($actionLabel !== '')
        <a href="{{ $actionUrl }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary hover:underline shrink-0">
            <span>{{ $actionLabel }}</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
    @endif
</div>
