@php($s = \App\Models\Setting::allKeyed())
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', ($s['site_name'] ?? 'Institut Pertanian'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none !important}</style>
</head>
<body class="flex min-h-screen flex-col bg-surface-tint font-body text-on-surface antialiased">
@php($nav = [
    'home' => ['Beranda', 'home'],
    'about' => ['Tentang', 'about'],
    'news.index' => ['Berita', 'news.*'],
    'announcements.index' => ['Pengumuman', 'announcements.*'],
    'programs.index' => ['Program Studi', 'programs.*'],
    'facilities.index' => ['Fasilitas', 'facilities.*'],
    'commodities.index' => ['Komoditas Kebun', 'commodities.*'],
])
<header x-data="{ open: false }" class="sticky top-0 z-30 border-b border-outline-variant bg-surface shadow-sm">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-gutter-lg px-gutter-md py-3 lg:px-gutter-lg lg:py-gutter-md">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-gutter-sm shrink-0">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-primary text-on-primary">
                @include('partials.icon', ['name' => 'eco', 'class' => 'h-6 w-6'])
            </div>
            <div class="flex min-w-0 flex-col">
                <span class="font-headline text-title-md leading-tight text-on-surface truncate">{{ $s['site_name'] ?? 'Institut Pertanian Banua Lestari' }}</span>
                <span class="font-body text-label-sm text-on-surface-variant">Kalimantan Selatan</span>
            </div>
        </a>
        <nav aria-label="Navigasi Utama" class="hidden items-center gap-gutter-lg lg:flex">
            @foreach ($nav as $r => [$label, $pattern])
                <a href="{{ route($r) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif class="py-1 font-label text-label-lg transition-colors duration-state-change ease-state-change {{ request()->routeIs($pattern) ? 'border-b-2 border-primary text-primary' : 'text-on-surface-variant hover:text-primary' }}">{{ $label }}</a>
            @endforeach
            @guest
                <a href="{{ route('login') }}" class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-full bg-primary px-4 py-2 font-label text-label-sm text-on-primary transition-colors duration-state-change ease-state-change hover:bg-primary-hover">Login Admin</a>
            @endguest
            @auth
                <a href="{{ route('admin.dashboard') }}" class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-full bg-primary px-4 py-2 font-label text-label-sm text-on-primary transition-colors duration-state-change ease-state-change hover:bg-primary-hover">Dashboard</a>
            @endauth
        </nav>
        <button type="button" @click="open = !open" :aria-expanded="open" aria-label="Buka menu navigasi" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded border border-outline-variant bg-surface-container-low text-on-surface transition-colors duration-state-change ease-state-change hover:bg-primary-container lg:hidden">
            @include('partials.icon', ['name' => 'menu', 'class' => 'h-5 w-5'])
        </button>
    </div>
    <nav x-show="open" x-cloak aria-label="Menu Mobile" class="flex flex-col gap-gutter-xs border-t border-outline-variant bg-surface px-gutter-md py-gutter-md lg:hidden">
        @foreach ($nav as $r => [$label, $pattern])
            <a href="{{ route($r) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif class="rounded px-3 py-2 font-label text-label-lg {{ request()->routeIs($pattern) ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">{{ $label }}</a>
        @endforeach
        @guest
            <a href="{{ route('login') }}" class="inline-flex self-start items-center justify-center whitespace-nowrap rounded-full bg-primary px-4 py-2 font-label text-label-sm text-on-primary transition-colors duration-state-change ease-state-change hover:bg-primary-hover">Login Admin</a>
        @endguest
        @auth
            <a href="{{ route('admin.dashboard') }}" class="inline-flex self-start items-center justify-center whitespace-nowrap rounded-full bg-primary px-4 py-2 font-label text-label-sm text-on-primary transition-colors duration-state-change ease-state-change hover:bg-primary-hover">Dashboard</a>
        @endauth
    </nav>
</header>
<main class="flex-1">@yield('content')</main>
<footer class="bg-hijau-hutan pt-section-sm pb-gutter-xl text-on-primary">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-gutter-xl border-b border-secondary px-gutter-md pb-gutter-xl lg:grid-cols-12 lg:px-gutter-lg">
        <div class="flex flex-col gap-gutter-md lg:col-span-5">
            <div class="flex items-center gap-gutter-sm">
                <div class="flex h-9 w-9 items-center justify-center rounded bg-primary text-on-primary">
                    @include('partials.icon', ['name' => 'eco', 'class' => 'h-5 w-5'])
                </div>
                <span class="font-headline text-title-lg text-on-primary">{{ $s['site_name'] ?? 'Institut Pertanian Banua Lestari' }}</span>
            </div>
            <p class="max-w-prose font-body text-body-md text-primary-container">{{ $s['hero_subtitle'] ?? 'Kampus pertanian terpadu yang berdedikasi pada pengembangan ilmu agronomi lahan basah, hortikultura tropis, dan pemberdayaan petani di Kalimantan Selatan.' }}</p>
        </div>
        <div class="flex flex-col gap-gutter-sm lg:col-span-4">
            <h3 class="font-title text-title-md text-on-primary">Alamat &amp; Kontak</h3>
            <p class="font-body text-body-sm text-primary-container">{{ $s['address'] ?? '' }}</p>
            <p class="font-body text-body-sm text-primary-container">Telepon: {{ $s['phone'] ?? '' }} · Email: {{ $s['email'] ?? '' }}</p>
        </div>
        <div class="flex flex-col gap-gutter-sm lg:col-span-3">
            <h3 class="font-title text-title-md text-on-primary">Tautan Cepat</h3>
            <ul class="flex flex-col gap-gutter-xs">
                <li><a class="font-body text-body-sm text-primary-container transition-colors duration-state-change hover:text-accent" href="{{ route('commodities.index') }}">Komoditas Kebun Percobaan</a></li>
                <li><a class="font-body text-body-sm text-primary-container transition-colors duration-state-change hover:text-accent" href="{{ route('programs.index') }}">Program Studi D3 &amp; S1</a></li>
                <li><a class="font-body text-body-sm text-primary-container transition-colors duration-state-change hover:text-accent" href="{{ route('facilities.index') }}">Fasilitas Kampus</a></li>
                <li><a class="font-body text-body-sm text-primary-container transition-colors duration-state-change hover:text-accent" href="{{ route('news.index') }}">Berita &amp; Pengumuman</a></li>
                <li><a class="font-body text-body-sm text-primary-container transition-colors duration-state-change hover:text-accent" href="{{ route('login') }}">Portal Admin</a></li>
            </ul>
        </div>
    </div>
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-gutter-sm px-gutter-md pt-gutter-lg lg:px-gutter-lg">
        <span class="font-body text-body-sm text-primary-container">© {{ date('Y') }} {{ $s['site_name'] ?? '' }}. Hak cipta dilindungi.</span>
        <span class="font-body text-body-sm text-primary-container">Banjarbaru, Kalimantan Selatan</span>
    </div>
</footer>
</body>
</html>
