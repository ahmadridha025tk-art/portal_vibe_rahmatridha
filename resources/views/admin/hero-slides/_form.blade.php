@php($s = $slide ?? null)
<div>
    <label class="block text-sm font-medium mb-1">Judul</label>
    <input type="text" name="title" value="{{ old('title', $s->title ?? '') }}" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0">
</div>
<div>
    <label class="block text-sm font-medium mb-1">Subjudul / Deskripsi</label>
    <textarea name="subtitle" rows="3" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0">{{ old('subtitle', $s->subtitle ?? '') }}</textarea>
</div>
<div>
    <label class="block text-sm font-medium mb-1">Gambar {{ isset($s) && $s->exists ? '(kosongkan jika tidak diganti)' : '' }}</label>
    @if(isset($s) && $s->image_url)
        <img src="{{ $s->image_url }}" alt="Preview" class="w-full max-w-md h-44 object-cover rounded border border-light-outline-variant mb-3">
    @endif
    <input type="file" name="image" accept="image/*" class="block w-full text-sm">
    <p class="text-xs text-light-on-surface-variant mt-1">JPG/PNG/WebP, maks. 4 MB.</p>
</div>
<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">Teks Tombol</label>
        <input type="text" name="button_text" value="{{ old('button_text', $s->button_text ?? '') }}" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">URL Tombol</label>
        <input type="text" name="button_url" value="{{ old('button_url', $s->button_url ?? '') }}" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0" placeholder="/program-studi">
    </div>
</div>
<div class="grid sm:grid-cols-2 gap-4 items-end">
    <div>
        <label class="block text-sm font-medium mb-1">Urutan</label>
        <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $s->sort_order ?? 0) }}" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0">
    </div>
    <label class="inline-flex items-center gap-2 pb-2">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $s->is_active ?? true)) class="rounded border-light-outline-variant text-light-primary focus:ring-0">
        <span class="text-sm font-medium">Aktif</span>
    </label>
</div>
