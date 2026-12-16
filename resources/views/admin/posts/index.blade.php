<x-admin.layout title="Berita & Pengumuman" heading="Berita & Pengumuman" subheading="Kelola konten berita dan pengumuman portal.">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 mb-4">
        <form method="GET" class="grid sm:grid-cols-4 gap-2 w-full lg:max-w-3xl">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul/konten..." class="sm:col-span-2 rounded-md border border-light-outline-variant px-3 py-2 text-sm focus:border-light-primary focus:ring-0">
            <select name="type" class="rounded-md border border-light-outline-variant px-3 py-2 text-sm focus:border-light-primary focus:ring-0">
                <option value="">Semua Jenis</option>
                <option value="news" @selected($type==='news')>Berita</option>
                <option value="announcement" @selected($type==='announcement')>Pengumuman</option>
            </select>
            <div class="flex gap-2">
                <select name="status" class="w-full rounded-md border border-light-outline-variant px-3 py-2 text-sm focus:border-light-primary focus:ring-0">
                    <option value="">Semua Status</option>
                    <option value="published" @selected($status==='published')>Terbit</option>
                    <option value="draft" @selected($status==='draft')>Draf</option>
                </select>
                <button class="px-4 py-2 rounded-md bg-light-primary text-white text-sm font-medium">Filter</button>
            </div>
        </form>
        <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-md bg-light-primary text-white text-sm font-medium">
            <span class="material-symbols-outlined text-[18px]">add</span>Tambah Konten
        </a>
    </div>

    <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant shadow-sm overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-light-surface-container-low text-left text-light-on-surface-variant">
                <tr>
                    <th class="px-4 py-3 font-medium">Judul</th>
                    <th class="px-4 py-3 font-medium">Jenis</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium">Terbit</th>
                    <th class="px-4 py-3 font-medium w-40">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($posts as $post)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-medium text-light-on-surface">{{ $post->title }}</p>
                            <p class="text-xs text-light-on-surface-variant">{{ $post->slug }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita' }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $post->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $post->status === 'published' ? 'Terbit' : 'Draf' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-light-on-surface-variant">{{ optional($post->published_at)->format('d M Y H:i') ?: '-' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.posts.edit', $post) }}" class="px-3 py-1.5 rounded border border-light-outline-variant hover:bg-light-surface-container-low">Edit</a>
                                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Hapus konten ini?')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1.5 rounded border border-red-200 text-red-700 hover:bg-red-50">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-light-on-surface-variant">Belum ada konten.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $posts->links() }}</div>
</x-admin.layout>
