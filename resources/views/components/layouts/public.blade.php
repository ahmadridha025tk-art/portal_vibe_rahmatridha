@props([
    'title' => 'Portal Resmi Politeknik Negeri Banjarmasin',
    'description' => 'Portal informasi publik Politeknik Negeri Banjarmasin: profil, program studi, fasilitas, prestasi mahasiswa, dan berita kampus.',
    'active' => '',
])
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $description }}">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-light-surface text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col">
        <x-site-header :active="$active" />

        <main class="flex-1">
            {{ $slot }}
        </main>

        <x-site-footer />
    </div>
</body>
</html>
