<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin · @yield('title')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none !important}</style>
</head>
<body class="flex min-h-screen flex-col bg-surface-tint font-body text-on-surface antialiased lg:flex-row" x-data="{ open: false }">
@php($menu = [
    ['admin.dashboard', 'Dashboard', ['admin', 'editor'], 'dashboard'],
    ['admin.posts.index', 'Berita & Pengumuman', ['admin', 'editor'], 'newspaper'],
    ['admin.commodities.index', 'Komoditas Kebun', ['admin', 'editor'], 'grass'],
    ['admin.programs.index', 'Program Studi', ['admin'], 'school'],
    ['admin.facilities.index', 'Fasilitas', ['admin'], 'science'],
    ['admin.settings.edit', 'Pengaturan Situs', ['admin'], 'settings'],
    ['admin.users.index', 'Pengguna', ['admin'], 'group'],
])
<aside class="z-40 hidden min-h-screen w-64 shrink-0 flex-col justify-between bg-hijau-hutan p-gutter-lg text-on-primary lg:flex">
    <div class="flex flex-col gap-gutter-xl">
        <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-gutter-sm">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-primary text-on-primary">
                    @include('partials.icon', ['name' => 'eco', 'class' => 'h-5 w-5'])
                </div>
                <div class="flex flex-col">
                    <span class="font-headline text-title-md leading-tight text-on-primary">Admin IPBL</span>
                    <span class="font-body text-label-sm text-primary-container">Panel Pengelola</span>
                </div>
            </div>
        </div>

        <nav aria-label="Navigasi Admin" class="flex flex-col gap-1">
            @foreach ($menu as [$r, $label, $roles, $icon])
                @if (in_array(auth()->user()->role, $roles))
                    @php($active = request()->routeIs(preg_replace('/\.(index|edit)$/', '.*', $r)))
                    <a href="{{ route($r) }}" @if ($active) aria-current="page" @endif class="flex items-center gap-gutter-sm rounded px-3 py-2.5 font-label text-label-md {{ $active ? 'bg-primary text-on-primary' : 'text-primary-container hover:bg-secondary' }}">
                        @include('partials.icon', ['name' => $icon, 'class' => 'h-5 w-5 shrink-0'])
                        <span>{{ $label }}</span>
                    </a>
                @endif
            @endforeach
            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-gutter-sm rounded px-3 py-2.5 font-label text-label-md text-primary-container hover:bg-secondary">
                @include('partials.icon', ['name' => 'arrow_forward', 'class' => 'h-5 w-5 shrink-0'])
                <span>Lihat Portal</span>
            </a>
        </nav>
    </div>

    <div class="flex items-center justify-between border-t border-secondary pt-gutter-md">
        <div class="flex min-w-0 flex-col">
            <span class="truncate font-label text-label-md text-on-primary">{{ auth()->user()->name }}</span>
            <span class="font-body text-label-sm text-primary-container">{{ ucfirst(auth()->user()->role) }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" aria-label="Keluar" class="text-primary-container hover:text-accent">
                @include('partials.icon', ['name' => 'logout', 'class' => 'h-5 w-5'])
            </button>
        </form>
    </div>
</aside>

<aside x-show="open" x-cloak @click.outside="open = false" class="fixed inset-y-0 left-0 z-40 flex min-h-screen w-64 flex-col justify-between bg-hijau-hutan p-gutter-lg text-on-primary lg:hidden">
    <div class="flex flex-col gap-gutter-xl">
        <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-gutter-sm">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-primary text-on-primary">
                    @include('partials.icon', ['name' => 'eco', 'class' => 'h-5 w-5'])
                </div>
                <div class="flex flex-col">
                    <span class="font-headline text-title-md leading-tight text-on-primary">Admin IPBL</span>
                    <span class="font-body text-label-sm text-primary-container">Panel Pengelola</span>
                </div>
            </div>
            <button type="button" @click="open = false" aria-label="Tutup menu" class="p-1 text-on-primary">
                @include('partials.icon', ['name' => 'close', 'class' => 'h-[22px] w-[22px]'])
            </button>
        </div>

        <nav aria-label="Navigasi Admin Mobile" class="flex flex-col gap-1">
            @foreach ($menu as [$r, $label, $roles, $icon])
                @if (in_array(auth()->user()->role, $roles))
                    @php($active = request()->routeIs(preg_replace('/\.(index|edit)$/', '.*', $r)))
                    <a href="{{ route($r) }}" @if ($active) aria-current="page" @endif class="flex items-center gap-gutter-sm rounded px-3 py-2.5 font-label text-label-md {{ $active ? 'bg-primary text-on-primary' : 'text-primary-container hover:bg-secondary' }}">
                        @include('partials.icon', ['name' => $icon, 'class' => 'h-5 w-5 shrink-0'])
                        <span>{{ $label }}</span>
                    </a>
                @endif
            @endforeach
            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-gutter-sm rounded px-3 py-2.5 font-label text-label-md text-primary-container hover:bg-secondary">
                @include('partials.icon', ['name' => 'arrow_forward', 'class' => 'h-5 w-5 shrink-0'])
                <span>Lihat Portal</span>
            </a>
        </nav>
    </div>

    <div class="flex items-center justify-between border-t border-secondary pt-gutter-md">
        <div class="flex min-w-0 flex-col">
            <span class="truncate font-label text-label-md text-on-primary">{{ auth()->user()->name }}</span>
            <span class="font-body text-label-sm text-primary-container">{{ ucfirst(auth()->user()->role) }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" aria-label="Keluar" class="text-primary-container hover:text-accent">
                @include('partials.icon', ['name' => 'logout', 'class' => 'h-5 w-5'])
            </button>
        </form>
    </div>
</aside>

<div class="flex min-w-0 flex-1 flex-col">
    <header class="flex items-center justify-between gap-gutter-md border-b border-outline-variant bg-surface px-gutter-md py-gutter-md lg:px-gutter-lg">
        <div class="flex min-w-0 items-center gap-gutter-sm">
            <button type="button" @click="open = !open" aria-label="Buka menu admin" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded border border-outline-variant bg-surface-container-low text-on-surface lg:hidden">
                @include('partials.icon', ['name' => 'menu', 'class' => 'h-[22px] w-[22px]'])
            </button>
            <h1 class="truncate font-headline text-headline-sm text-on-surface">@yield('title')</h1>
        </div>
        <div class="flex items-center gap-gutter-sm">@yield('topbar-action')</div>
    </header>

    <main class="flex-1 p-gutter-md lg:p-gutter-lg">
        @if (session('success'))
            <div class="mb-gutter-lg rounded-md border border-outline-variant bg-primary-container px-gutter-lg py-gutter-md font-body text-body-md text-on-primary-container">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
