@props([
    'label' => null,
    'title',
    'subtitle' => null,
    'align' => 'left',
    'light' => false,
])

@php
    $isCenter = $align === 'center';
@endphp

<div class="{{ $isCenter ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl' }}">
    @if($label)
        <p class="inline-flex items-center gap-3 text-[12px] font-semibold tracking-[0.18em] uppercase {{ $light ? 'text-accent' : 'text-primary' }}">
            <span class="h-px w-8 {{ $light ? 'bg-accent' : 'bg-accent' }}" aria-hidden="true"></span>
            <span>{{ $label }}</span>
            @if($isCenter)
                <span class="h-px w-8 bg-accent" aria-hidden="true"></span>
            @endif
        </p>
    @endif
    <h2 class="mt-4 font-display text-[30px] font-semibold leading-tight tracking-tight sm:text-[36px] {{ $light ? 'text-white' : 'text-ink' }}">
        {{ $title }}
    </h2>
    @if($subtitle)
        <p class="mt-4 text-[15px] leading-7 {{ $light ? 'text-white/78' : 'text-ink-muted' }}">
            {{ $subtitle }}
        </p>
    @endif
</div>
