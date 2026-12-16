<x-admin.layout title="Tambah Tautan" heading="Tambah Tautan" subheading="Tambah tautan baru.">
    <div class="max-w-2xl bg-light-surface-container-lowest rounded-lg border border-light-outline-variant shadow-sm p-6">
        <form method="POST" action="{{ route('admin.site-links.store') }}" class="space-y-5">@csrf @include('admin.site-links._form')
            <div class="flex items-center gap-3 pt-2"><button class="px-5 py-2.5 rounded-md bg-light-primary text-white font-medium">Simpan</button><a href="{{ route('admin.site-links.index') }}" class="px-5 py-2.5 rounded-md border border-light-outline-variant">Batal</a></div>
        </form>
    </div>
</x-admin.layout>
