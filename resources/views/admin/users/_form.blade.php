@php($p=$user ?? null)
<div><label class="block text-sm font-medium mb-1">Nama *</label><input type="text" name="name" value="{{ old('name',$p->name ?? '') }}" required class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0"></div>
<div><label class="block text-sm font-medium mb-1">Email *</label><input type="email" name="email" value="{{ old('email',$p->email ?? '') }}" required class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0"></div>
<div><label class="block text-sm font-medium mb-1">Peran *</label>
    <select name="role" class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0" required>
        <option value="editor" @selected(old('role',$p->role ?? 'editor')==='editor')>Editor</option>
        <option value="admin" @selected(old('role',$p->role ?? '')==='admin')>Admin</option>
    </select>
</div>
<div class="grid sm:grid-cols-2 gap-4">
    <div><label class="block text-sm font-medium mb-1">Kata Sandi {{ ($showPassword ?? false) ? '*' : '(kosongkan jika tidak diubah)' }}</label><input type="password" name="password" {{ ($showPassword ?? false) ? 'required' : '' }} class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0" autocomplete="new-password"></div>
    <div><label class="block text-sm font-medium mb-1">Konfirmasi Kata Sandi</label><input type="password" name="password_confirmation" {{ ($showPassword ?? false) ? 'required' : '' }} class="w-full rounded-md border border-light-outline-variant px-3 py-2 focus:border-light-primary focus:ring-0" autocomplete="new-password"></div>
</div>
