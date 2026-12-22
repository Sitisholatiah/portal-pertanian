@php($s = \App\Models\Setting::allKeyed())
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $s['site_name'] ?? 'Institut Pertanian')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none !important}</style>
</head>
<body class="bg-white font-sans text-slate-800 antialiased">
@php($nav = ['home' => 'Beranda', 'about' => 'Tentang', 'news.index' => 'Berita', 'announcements.index' => 'Pengumuman', 'programs.index' => 'Program Studi', 'facilities.index' => 'Fasilitas', 'commodities.index' => 'Komoditas Kebun'])
<header x-data="{ open: false }" class="sticky top-0 z-30 border-b border-leaf-100 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
        <a href="{{ route('home') }}" class="font-serif text-lg font-bold text-leaf-700">🌱 {{ $s['site_name'] ?? 'Institut Pertanian' }}</a>
        <button @click="open = !open" class="rounded p-2 text-leaf-700 lg:hidden" aria-label="Menu">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <nav class="hidden items-center gap-1 lg:flex">
            @foreach ($nav as $r => $label)
                <a href="{{ route($r) }}" class="rounded-full px-3 py-1.5 text-sm font-medium {{ request()->routeIs(str_replace('.index', '.*', $r)) ? 'bg-leaf-100 text-leaf-700' : 'text-slate-600 hover:bg-leaf-50' }}">{{ $label }}</a>
            @endforeach
        </nav>
    </div>
    <nav x-show="open" x-cloak class="border-t border-leaf-100 px-4 pb-3 lg:hidden">
        @foreach ($nav as $r => $label)
            <a href="{{ route($r) }}" class="block rounded px-2 py-2 text-sm font-medium text-slate-700 hover:bg-leaf-50">{{ $label }}</a>
        @endforeach
    </nav>
</header>
<main>@yield('content')</main>
<footer class="mt-16 bg-leaf-900 text-leaf-100">
    <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 md:grid-cols-3">
        <div><p class="font-serif text-lg font-bold">{{ $s['site_name'] ?? '' }}</p><p class="mt-2 text-sm text-leaf-200">{{ $s['hero_subtitle'] ?? '' }}</p></div>
        <div class="text-sm"><p class="font-semibold">Kontak</p><p class="mt-2">{{ $s['address'] ?? '' }}</p><p>{{ $s['phone'] ?? '' }}</p><p>{{ $s['email'] ?? '' }}</p></div>
        <div class="text-sm"><p class="font-semibold">Tautan</p>
            <ul class="mt-2 space-y-1"><li><a class="hover:underline" href="{{ route('commodities.index') }}">Katalog Komoditas</a></li><li><a class="hover:underline" href="{{ route('programs.index') }}">Program Studi</a></li><li><a class="hover:underline" href="{{ route('login') }}">Login Admin</a></li></ul></div>
    </div>
    <p class="border-t border-white/10 py-4 text-center text-xs text-leaf-200">© {{ date('Y') }} {{ $s['site_name'] ?? '' }}. Hak cipta dilindungi.</p>
</footer>
</body>
</html>
