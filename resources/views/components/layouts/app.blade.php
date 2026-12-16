<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $metaDescription ?? 'Portal resmi Politeknik Negeri Banjarmasin — informasi kampus, program studi, berita, dan layanan akademik.' }}">
    <title>{{ isset($title) ? $title . ' — Politeknik Negeri Banjarmasin' : 'Politeknik Negeri Banjarmasin — Portal Resmi' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,600;6..96,700&family=Instrument+Sans:wght@400;500;600;700&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface text-ink antialiased">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded focus:bg-primary focus:px-4 focus:py-2 focus:text-white">Lompat ke konten utama</a>

    <x-navbar />

    <main id="konten-utama">
        {{ $slot }}
    </main>

    <x-footer :site-links="$siteLinks ?? []" />
</body>
</html>
