<x-admin.layout title="Pengguna" heading="Manajemen Pengguna" subheading="Kelola akun admin dan editor.">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
        <form method="GET" class="flex items-center gap-2 w-full sm:max-w-sm">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama/email..." class="w-full rounded-md border border-light-outline-variant px-3 py-2 text-sm focus:border-light-primary focus:ring-0">
            <button class="px-4 py-2 rounded-md bg-light-primary text-white text-sm font-medium">Cari</button>
        </form>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-md bg-light-primary text-white text-sm font-medium"><span class="material-symbols-outlined text-[18px]">add</span>Tambah Pengguna</a>
    </div>

    <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant shadow-sm overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-light-surface-container-low text-left text-light-on-surface-variant"><tr>
                <th class="px-4 py-3 font-medium">Nama</th><th class="px-4 py-3 font-medium">Email</th><th class="px-4 py-3 font-medium">Peran</th><th class="px-4 py-3 font-medium w-40">Aksi</th>
            </tr></thead>
            <tbody class="divide-y divide-light-outline-variant">
            @forelse($users as $u)
                <tr>
                    <td class="px-4 py-3 font-medium text-light-on-surface">{{ $u->name }}</td>
                    <td class="px-4 py-3">{{ $u->email }}</td>
                    <td class="px-4 py-3"><span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $u->role === 'admin' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800' }}">{{ ucfirst($u->role) }}</span></td>
                    <td class="px-4 py-3"><div class="flex items-center gap-2">
                        <a href="{{ route('admin.users.edit',$u) }}" class="px-3 py-1.5 rounded border border-light-outline-variant hover:bg-light-surface-container-low">Edit</a>
                        @if(auth()->id() !== $u->id)
                            <form method="POST" action="{{ route('admin.users.destroy',$u) }}" onsubmit="return confirm('Hapus pengguna ini?')">@csrf @method('DELETE')<button class="px-3 py-1.5 rounded border border-red-200 text-red-700 hover:bg-red-50">Hapus</button></form>
                        @endif
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-10 text-center text-light-on-surface-variant">Belum ada pengguna.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
</x-admin.layout>
