<x-admin.layout title="Tautan" heading="Tautan Sistem Informasi" subheading="Kelola tautan yang tampil di footer situs.">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
        <form method="GET" class="flex items-center gap-2 w-full sm:max-w-sm">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari label/URL..." class="w-full rounded-md border border-light-outline-variant px-3 py-2 text-sm focus:border-light-primary focus:ring-0">
            <button class="px-4 py-2 rounded-md bg-light-primary text-white text-sm font-medium">Cari</button>
        </form>
        <a href="{{ route('admin.site-links.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-md bg-light-primary text-white text-sm font-medium"><span class="material-symbols-outlined text-[18px]">add</span>Tambah</a>
    </div>
    <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant shadow-sm overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-light-surface-container-low text-left text-light-on-surface-variant"><tr>
                <th class="px-4 py-3 font-medium">Label</th><th class="px-4 py-3 font-medium">URL</th><th class="px-4 py-3 font-medium">Grup</th><th class="px-4 py-3 font-medium">Status</th><th class="px-4 py-3 font-medium w-40">Aksi</th>
            </tr></thead>
            <tbody class="divide-y divide-light-outline-variant">
            @forelse($items as $item)
                <tr>
                    <td class="px-4 py-3 font-medium text-light-on-surface">{{ $item->label }}</td>
                    <td class="px-4 py-3 text-light-on-surface-variant break-all">{{ $item->url }}</td>
                    <td class="px-4 py-3">{{ $item->group ?: '-' }}</td>
                    <td class="px-4 py-3"><span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $item->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="px-4 py-3"><div class="flex items-center gap-2">
                        <a href="{{ route('admin.site-links.edit',$item) }}" class="px-3 py-1.5 rounded border border-light-outline-variant hover:bg-light-surface-container-low">Edit</a>
                        <form method="POST" action="{{ route('admin.site-links.destroy',$item) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="px-3 py-1.5 rounded border border-red-200 text-red-700 hover:bg-red-50">Hapus</button></form>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-10 text-center text-light-on-surface-variant">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</x-admin.layout>
