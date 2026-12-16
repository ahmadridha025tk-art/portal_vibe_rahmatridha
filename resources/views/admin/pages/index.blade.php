<x-admin.layout title="Sambutan & Visi-Misi" heading="Sambutan & Visi-Misi" subheading="Kelola konten sambutan pimpinan dan visi-misi institusi.">
    <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant shadow-sm overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-light-surface-container-low text-left text-light-on-surface-variant">
                <tr>
                    <th class="px-4 py-3 font-medium">Halaman</th>
                    <th class="px-4 py-3 font-medium">Judul</th>
                    <th class="px-4 py-3 font-medium">Diperbarui</th>
                    <th class="px-4 py-3 font-medium w-28">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($pages as $page)
                    <tr>
                        <td class="px-4 py-3 font-medium text-light-on-surface">{{ $page->key === 'sambutan' ? 'Sambutan Pimpinan' : 'Visi & Misi' }}</td>
                        <td class="px-4 py-3">{{ $page->title }}</td>
                        <td class="px-4 py-3 text-light-on-surface-variant">{{ $page->updated_at?->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.pages.edit', $page) }}" class="px-3 py-1.5 rounded border border-light-outline-variant hover:bg-light-surface-container-low">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-10 text-center text-light-on-surface-variant">Data halaman belum tersedia. Jalankan seeder.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.layout>
