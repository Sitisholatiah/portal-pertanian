<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin · @yield('title')</title>@vite(['resources/css/app.css', 'resources/js/app.js'])</head>
<body class="bg-slate-50 font-sans text-slate-800" x-data="{ open: false }">
@php($menu = [['admin.dashboard', 'Dashboard', ['admin', 'editor']], ['admin.posts.index', 'Berita & Pengumuman', ['admin', 'editor']], ['admin.commodities.index', 'Komoditas Kebun', ['admin', 'editor']], ['admin.programs.index', 'Program Studi', ['admin']], ['admin.facilities.index', 'Fasilitas', ['admin']], ['admin.settings.edit', 'Pengaturan Situs', ['admin']], ['admin.users.index', 'Pengguna', ['admin']]])
<div class="flex min-h-screen">
    <aside :class="open ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 w-64 bg-leaf-900 p-5 text-leaf-100 transition md:static md:translate-x-0">
        <p class="font-serif text-lg font-bold">🌱 Panel Admin</p>
        <nav class="mt-6 space-y-1 text-sm">
            @foreach ($menu as [$r, $label, $roles])
                @if (in_array(auth()->user()->role, $roles))
                    <a href="{{ route($r) }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs(preg_replace('/\.(index|edit)$/', '.*', $r)) ? 'bg-white/15 font-semibold' : 'hover:bg-white/10' }}">{{ $label }}</a>
                @endif
            @endforeach
            <a href="{{ route('home') }}" target="_blank" class="block rounded-lg px-3 py-2 hover:bg-white/10">Lihat Portal ↗</a>
        </nav>
    </aside>
    <div class="min-w-0 flex-1">
        <header class="flex items-center justify-between border-b bg-white px-4 py-3">
            <button @click="open = !open" class="rounded p-1 md:hidden" aria-label="Menu"><svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
            <h1 class="font-semibold">@yield('title')</h1>
            <form method="POST" action="{{ route('logout') }}" class="flex items-center gap-3 text-sm">@csrf<span class="hidden text-slate-500 sm:inline">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span><button class="rounded-lg border px-3 py-1 hover:bg-slate-50">Keluar</button></form>
        </header>
        <main class="p-4 md:p-6">
            @if (session('success'))<div class="mb-4 rounded-lg bg-leaf-100 px-4 py-3 text-sm text-leaf-900">{{ session('success') }}</div>@endif
            @yield('content')
        </main>
    </div>
</div>
</body></html>
