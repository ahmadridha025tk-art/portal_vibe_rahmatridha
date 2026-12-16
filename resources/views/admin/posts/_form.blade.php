@php($p = $post ?? null)
<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">Jenis *</label>
        <select name="type" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0" required>
            <option value="news" @selected(old('type', $p->type ?? 'news')==='news')>Berita</option>
            <option value="announcement" @selected(old('type', $p->type ?? '')==='announcement')>Pengumuman</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Status *</label>
        <select name="status" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0" required>
            <option value="draft" @selected(old('status', $p->status ?? 'draft')==='draft')>Draf</option>
            <option value="published" @selected(old('status', $p->status ?? '')==='published')>Terbit</option>
        </select>
    </div>
</div>
<div>
    <label class="block text-sm font-medium mb-1">Judul *</label>
    <input type="text" name="title" value="{{ old('title', $p->title ?? '') }}" required class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0">
</div>
<div>
    <label class="block text-sm font-medium mb-1">Slug (opsional, otomatis dari judul)</label>
    <input type="text" name="slug" value="{{ old('slug', $p->slug ?? '') }}" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0" placeholder="contoh-judul-berita">
</div>
<div>
    <label class="block text-sm font-medium mb-1">Ringkasan</label>
    <textarea name="excerpt" rows="2" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0">{{ old('excerpt', $p->excerpt ?? '') }}</textarea>
</div>
<div>
    <label class="block text-sm font-medium mb-1">Konten *</label>
    <textarea name="content" rows="10" required class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0">{{ old('content', $p->content ?? '') }}</textarea>
</div>
<div class="grid sm:grid-cols-2 gap-4 items-start">
    <div>
        <label class="block text-sm font-medium mb-1">Tanggal Terbit</label>
        <input type="datetime-local" name="published_at" value="{{ old('published_at', isset($p->published_at) ? $p->published_at->format('Y-m-d\TH:i') : '') }}" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0">
        <p class="text-xs text-light-on-surface-variant mt-1">Kosongkan untuk memakai waktu saat diterbitkan.</p>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Gambar</label>
        @if(isset($p) && $p->image_url)
            <img src="{{ $p->image_url }}" alt="Preview" class="w-full max-w-xs h-36 object-cover rounded border border-light-outline-variant mb-2">
            <label class="inline-flex items-center gap-2 text-sm mb-2"><input type="checkbox" name="remove_image" value="1" class="rounded border-light-outline-variant text-light-primary focus:ring-0"> Hapus gambar</label>
        @endif
        <input type="file" name="image" accept="image/*" class="block w-full text-sm">
        <p class="text-xs text-light-on-surface-variant mt-1">JPG/PNG/WebP, maks. 2 MB.</p>
    </div>
</div>
