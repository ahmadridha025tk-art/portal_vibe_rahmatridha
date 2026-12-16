<x-admin.layout title="Dashboard" heading="Dashboard" subheading="Ringkasan konten portal Poliban.">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach ($stats as $stat)
            <a href="{{ route($stat['route']) }}" class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-5 shadow-sm hover:border-light-primary transition">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $stat['label'] }}</p>
                        <p class="font-headline text-headline-md text-light-on-surface mt-1 tabular-nums">{{ $stat['value'] }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-md bg-light-surface-container text-light-primary flex items-center justify-center">
                        <span class="material-symbols-outlined" aria-hidden="true">{{ $stat['icon'] }}</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-6 bg-light-surface-container-lowest rounded-lg border border-light-outline-variant shadow-sm">
        <div class="px-5 py-4 border-b border-light-outline-variant flex items-center justify-between gap-4">
            <div>
                <h2 class="font-title text-title-lg text-light-on-surface">Konten Terbaru</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant">Berita dan pengumuman yang terakhir diperbarui.</p>
            </div>
            <a href="{{ route('admin.posts.index') }}" class="text-sm font-medium text-light-primary hover:underline">Kelola</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-light-surface-container-low text-left text-light-on-surface-variant">
                    <tr>
                        <th class="px-5 py-3 font-medium">Judul</th>
                        <th class="px-5 py-3 font-medium">Jenis</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 font-medium">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($recentPosts as $post)
                        <tr>
                            <td class="px-5 py-3 font-medium text-light-on-surface">{{ $post->title }}</td>
                            <td class="px-5 py-3">{{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita' }}</td>
                            <td class="px-5 py-3">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $post->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $post->status === 'published' ? 'Terbit' : 'Draf' }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-light-on-surface-variant">{{ optional($post->published_at ?? $post->created_at)->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-light-on-surface-variant">Belum ada konten.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin.layout>
