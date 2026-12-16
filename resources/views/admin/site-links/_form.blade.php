@php($p=$item ?? null)
<div><label class="block text-sm font-medium mb-1">Label *</label><input type="text" name="label" value="{{ old('label',$p->label ?? '') }}" required class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0"></div>
<div><label class="block text-sm font-medium mb-1">URL *</label><input type="text" name="url" value="{{ old('url',$p->url ?? '') }}" required class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0" placeholder="https://..."></div>
<div class="grid sm:grid-cols-2 gap-4">
    <div><label class="block text-sm font-medium mb-1">Grup</label><input type="text" name="group" value="{{ old('group',$p->group ?? 'sistem_informasi') }}" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0"></div>
    <div><label class="block text-sm font-medium mb-1">Urutan</label><input type="number" name="sort_order" min="0" value="{{ old('sort_order',$p->sort_order ?? 0) }}" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0"></div>
</div>
<label class="inline-flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$p->is_active ?? true)) class="rounded border-light-outline-variant text-light-primary focus:ring-0"><span class="text-sm font-medium">Aktif</span></label>
