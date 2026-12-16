<x-admin.layout title="Edit Pengguna" heading="Edit Pengguna" subheading="Perbarui data akun pengguna.">
    <div class="max-w-2xl bg-light-surface-container-lowest rounded-lg border border-light-outline-variant shadow-sm p-6">
        <form method="POST" action="{{ route('admin.users.update',$user) }}" class="space-y-5">@csrf @method('PUT') @include('admin.users._form', ['showPassword' => false])
            <div class="flex items-center gap-3 pt-2"><button class="px-5 py-2.5 rounded-md bg-light-primary text-white font-medium">Simpan Perubahan</button><a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 rounded-md border border-light-outline-variant">Batal</a></div>
        </form>
    </div>
</x-admin.layout>
