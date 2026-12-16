@php($p=$item ?? null)
<div><label class="block text-sm font-medium mb-1">Nama *</label><input type="text" name="name" value="{{ old('name',$p->name ?? '') }}" required class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0"></div>
<div><label class="block text-sm font-medium mb-1">Peran / Asal</label><input type="text" name="role_or_origin" value="{{ old('role_or_origin',$p->role_or_origin ?? '') }}" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0" placeholder="Alumni D3 TI — Software Engineer"></div>
<div><label class="block text-sm font-medium mb-1">Isi Testimoni *</label><textarea name="content" rows="5" required class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0">{{ old('content',$p->content ?? '') }}</textarea></div>
<div>
    <label class="block text-sm font-medium mb-1">Foto</label>
    @if(isset($p) && $p->photo_url)<img src="{{ $p->photo_url }}" alt="Preview" class="w-20 h-20 object-cover rounded-full border border-light-outline-variant mb-2"><label class="inline-flex items-center gap-2 text-sm mb-2 ml-2"><input type="checkbox" name="remove_photo" value="1" class="rounded border-light-outline-variant text-light-primary focus:ring-0"> Hapus foto</label>@endif
    <input type="file" name="photo" accept="image/*" class="block w-full text-sm">
</div>
<div class="grid sm:grid-cols-2 gap-4 items-end">
    <div><label class="block text-sm font-medium mb-1">Urutan</label><input type="number" name="sort_order" min="0" value="{{ old('sort_order',$p->sort_order ?? 0) }}" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0"></div>
    <label class="inline-flex items-center gap-2 pb-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$p->is_active ?? true)) class="rounded border-light-outline-variant text-light-primary focus:ring-0"><span class="text-sm font-medium">Aktif</span></label>
</div>
