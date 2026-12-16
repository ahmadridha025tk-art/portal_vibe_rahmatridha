@php($p=$item ?? null)
<div><label class="block text-sm font-medium mb-1">Nama Program Studi *</label><input type="text" name="name" value="{{ old('name',$p->name ?? '') }}" required class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0"></div>
<div class="grid sm:grid-cols-2 gap-4">
    <div><label class="block text-sm font-medium mb-1">Jenjang</label><input type="text" name="level" value="{{ old('level',$p->level ?? '') }}" placeholder="D3 / D4 / S2" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0"></div>
    <div><label class="block text-sm font-medium mb-1">Akreditasi</label><input type="text" name="accreditation" value="{{ old('accreditation',$p->accreditation ?? '') }}" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0"></div>
</div>
<div><label class="block text-sm font-medium mb-1">Slug (opsional)</label><input type="text" name="slug" value="{{ old('slug',$p->slug ?? '') }}" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0"></div>
<div><label class="block text-sm font-medium mb-1">Deskripsi</label><textarea name="description" rows="4" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0">{{ old('description',$p->description ?? '') }}</textarea></div>
<div>
    <label class="block text-sm font-medium mb-1">Gambar</label>
    @if(isset($p) && $p->image_url)<img src="{{ $p->image_url }}" alt="Preview" class="w-full max-w-xs h-36 object-cover rounded border border-light-outline-variant mb-2"><label class="inline-flex items-center gap-2 text-sm mb-2"><input type="checkbox" name="remove_image" value="1" class="rounded border-light-outline-variant text-light-primary focus:ring-0"> Hapus gambar</label>@endif
    <input type="file" name="image" accept="image/*" class="block w-full text-sm">
</div>
<div class="grid sm:grid-cols-2 gap-4 items-end">
    <div><label class="block text-sm font-medium mb-1">Urutan</label><input type="number" name="sort_order" min="0" value="{{ old('sort_order',$p->sort_order ?? 0) }}" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0"></div>
    <label class="inline-flex items-center gap-2 pb-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$p->is_active ?? true)) class="rounded border-light-outline-variant text-light-primary focus:ring-0"><span class="text-sm font-medium">Aktif</span></label>
</div>
