<x-admin.layout title="Edit Halaman" heading="Edit Halaman" subheading="Perbarui konten {{ $page->key === 'sambutan' ? 'sambutan pimpinan' : 'visi & misi' }}.">
    <div class="max-w-4xl bg-light-surface-container-lowest rounded-lg border border-light-outline-variant shadow-sm p-6">
        <form method="POST" action="{{ route('admin.pages.update', $page) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium mb-1">Kunci Halaman</label>
                <input type="text" value="{{ $page->key }}" disabled class="w-full rounded-md border border-light-outline-variant px-3 py-2 bg-light-surface-container-low text-light-on-surface-variant">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Judul *</label>
                <input type="text" name="title" value="{{ old('title', $page->title) }}" required class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Konten *</label>
                <textarea name="content" rows="14" required class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0">{{ old('content', $page->content) }}</textarea>
                <p class="text-xs text-light-on-surface-variant mt-1">Gunakan baris baru untuk memisahkan paragraf. Untuk Visi-Misi, tulis "Visi:" dan "Misi:" di baris terpisah.</p>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Gambar</label>
                @if($page->image_url)
                    <img src="{{ $page->image_url }}" alt="Preview" class="w-full max-w-sm h-48 object-cover rounded border border-light-outline-variant mb-2">
                    <label class="inline-flex items-center gap-2 text-sm mb-2"><input type="checkbox" name="remove_image" value="1" class="rounded border-light-outline-variant text-light-primary focus:ring-0"> Hapus gambar</label>
                @endif
                <input type="file" name="image" accept="image/*" class="block w-full text-sm">
            </div>
            <div class="flex items-center gap-3 pt-2">
                <button class="px-5 py-2.5 rounded-md bg-light-primary text-white font-medium">Simpan Perubahan</button>
                <a href="{{ route('admin.pages.index') }}" class="px-5 py-2.5 rounded-md border border-light-outline-variant">Batal</a>
            </div>
        </form>
    </div>
</x-admin.layout>
