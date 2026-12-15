@props(['post' => []])

<a href="{{ route('berita.show', $post['slug']) }}"
   class="group bg-light-surface-container-lowest rounded-lg border border-light-outline-variant overflow-hidden shadow-sm hover:border-light-primary transition-colors duration-state-change flex flex-col h-full">
    <div class="aspect-video w-full bg-light-surface-variant overflow-hidden">
        <img src="{{ $post['image'] }}"
             alt="{{ $post['alt'] }}"
             loading="lazy"
             class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-surface-enter">
    </div>
    <div class="p-5 flex flex-col gap-2 flex-1">
        <header class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-light-primary">
                {{ strtoupper($post['category']) }} • {{ $post['short_date'] }}
            </span>
            <h3 class="font-title text-title-md text-light-on-surface group-hover:text-light-primary transition-colors duration-state-change text-balance">
                {{ $post['title'] }}
            </h3>
        </header>
        <p class="font-body text-body-md text-light-on-surface-variant line-clamp-2 text-pretty">
            {{ $post['excerpt'] }}
        </p>
    </div>
</a>
