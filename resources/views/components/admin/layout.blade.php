<x-layouts.admin :title="$title ?? 'Dashboard'" :heading="$heading ?? ($title ?? 'Dashboard')" :subheading="$subheading ?? null">
    {{ $slot }}
</x-layouts.admin>
