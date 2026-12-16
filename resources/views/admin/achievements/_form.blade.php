@php($p=$item ?? null)
<div class="grid sm:grid-cols-2 gap-4">
    <div><label class="block text-sm font-medium mb-1">Jenis *</label>
        <select name="type" required class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0">
            <option value="prestasi" @selected(old('type',$p->type ?? 'prestasi')==='prestasi')>Prestasi</option>
            <option value="karya" @selected(old('type',$p->type ?? '')==='karya')>Karya</option>
        </select>
    </div>
    <div><label class="block text-sm font-medium mb-1">Tahun *</label><input type="number" name="year" min="2000" max="2100" value="{{ old('year',$p->year ?? now()->year) }}" required class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0"></div>
</div>
<div><label class="block text-sm font-medium mb-1">Judul Prestasi/Karya *</label><input type="text" name="title" value="{{ old('title',$p->title ?? '') }}" required class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0"></div>
<div class="grid sm:grid-cols-2 gap-4">
    <div><label class="block text-sm font-medium mb-1">Nama Mahasiswa/Tim *</label><input type="text" name="student_name" value="{{ old('student_name',$p->student_name ?? '') }}" required class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0"></div>
    <div><label class="block text-sm font-medium mb-1">Tingkat</label><input type="text" name="level" value="{{ old('level',$p->level ?? '') }}" placeholder="Lokal / Nasional / Internasional" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0"></div>
</div>
<div class="grid sm:grid-cols-2 gap-4">
    <div><label class="block text-sm font-medium mb-1">Program Studi</label>
        <select name="study_program_id" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0">
            <option value="">- Pilih -</option>
            @foreach($studyPrograms as $sp)<option value="{{ $sp->id }}" @selected((string)old('study_program_id',$p->study_program_id ?? '')===(string)$sp->id)>{{ $sp->name }}</option>@endforeach
        </select>
    </div>
    <div><label class="block text-sm font-medium mb-1">Slug (opsional)</label><input type="text" name="slug" value="{{ old('slug',$p->slug ?? '') }}" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0"></div>
</div>
<div><label class="block text-sm font-medium mb-1">Deskripsi</label><textarea name="description" rows="4" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0">{{ old('description',$p->description ?? '') }}</textarea></div>
<div>
    <label class="block text-sm font-medium mb-1">Gambar</label>
    @if(isset($p) && $p->image_url)<img src="{{ $p->image_url }}" alt="Preview" class="w-full max-w-xs h-36 object-cover rounded border border-light-outline-variant mb-2"><label class="inline-flex items-center gap-2 text-sm mb-2"><input type="checkbox" name="remove_image" value="1" class="rounded border-light-outline-variant text-light-primary focus:ring-0"> Hapus gambar</label>@endif
    <input type="file" name="image" accept="image/*" class="block w-full text-sm">
</div>
<label class="inline-flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$p->is_active ?? true)) class="rounded border-light-outline-variant text-light-primary focus:ring-0"><span class="text-sm font-medium">Aktif</span></label>
