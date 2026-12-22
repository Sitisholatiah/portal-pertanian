@extends('layouts.app')
@section('content')
@php($s = \App\Models\Setting::allKeyed())
<section class="bg-gradient-to-br from-leaf-700 to-leaf-900 text-white">
    <div class="mx-auto max-w-6xl px-4 py-16 md:py-24">
        <p class="text-sm font-semibold uppercase tracking-widest text-wheat-100">{{ $s['site_name'] ?? '' }}</p>
        <h1 class="mt-3 max-w-3xl font-serif text-3xl font-bold leading-tight md:text-5xl">{{ $s['hero_title'] ?? '' }}</h1>
        <p class="mt-4 max-w-2xl text-leaf-100">{{ $s['hero_subtitle'] ?? '' }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('commodities.index') }}" class="rounded-full bg-wheat-500 px-6 py-3 text-sm font-bold text-leaf-900 hover:brightness-110">Jelajahi Kebun Percobaan</a>
            <a href="{{ route('programs.index') }}" class="rounded-full border border-white/40 px-6 py-3 text-sm font-semibold hover:bg-white/10">Program Studi</a>
        </div>
    </div>
</section>

<section class="mx-auto grid max-w-6xl gap-8 px-4 py-14 md:grid-cols-5">
    <div class="md:col-span-3">
        <h2 class="font-serif text-2xl font-bold text-leaf-900">Sambutan Rektor</h2>
        <div class="mt-4 space-y-3 text-slate-600">@foreach (explode("\n\n", $s['greeting'] ?? '') as $p)<p>{{ $p }}</p>@endforeach</div>
        <p class="mt-4 font-semibold text-leaf-700">{{ $s['greeting_name'] ?? '' }}</p>
    </div>
    <div class="rounded-2xl bg-leaf-50 p-6 md:col-span-2">
        <h2 class="font-serif text-xl font-bold text-leaf-900">Visi</h2>
        <p class="mt-2 text-sm text-slate-700">{{ $s['vision'] ?? '' }}</p>
        <a href="{{ route('about') }}" class="mt-4 inline-block text-sm font-semibold text-leaf-700 hover:underline">Lihat visi &amp; misi →</a>
    </div>
</section>

<section class="bg-leaf-50 py-14">
    <div class="mx-auto max-w-6xl px-4">
        <div class="flex items-end justify-between"><h2 class="font-serif text-2xl font-bold text-leaf-900">Katalog Komoditas Kebun Percobaan</h2><a href="{{ route('commodities.index') }}" class="text-sm font-semibold text-leaf-700 hover:underline">Semua →</a></div>
        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">@foreach ($commodities as $commodity)@include('partials.commodity-card')@endforeach</div>
    </div>
</section>

<section class="mx-auto grid max-w-6xl gap-10 px-4 py-14 lg:grid-cols-3">
    <div class="lg:col-span-2">
        <div class="flex items-end justify-between"><h2 class="font-serif text-2xl font-bold text-leaf-900">Berita Terbaru</h2><a href="{{ route('news.index') }}" class="text-sm font-semibold text-leaf-700 hover:underline">Semua →</a></div>
        <div class="mt-6 grid gap-5 sm:grid-cols-2">@foreach ($news as $post)@include('partials.post-card')@endforeach</div>
    </div>
    <div>
        <h2 class="font-serif text-2xl font-bold text-leaf-900">Pengumuman</h2>
        <ul class="mt-6 divide-y divide-leaf-100 rounded-2xl border border-leaf-100">
            @foreach ($announcements as $a)
                <li><a href="{{ route('posts.show', $a) }}" class="block p-4 hover:bg-leaf-50"><p class="text-xs text-slate-500">{{ $a->published_at?->translatedFormat('d M Y') }}</p><p class="text-sm font-semibold text-slate-800">{{ $a->title }}</p></a></li>
            @endforeach
        </ul>
    </div>
</section>

<section class="bg-leaf-50 py-14">
    <div class="mx-auto max-w-6xl px-4">
        <h2 class="font-serif text-2xl font-bold text-leaf-900">Program Studi</h2>
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($programs as $p)
                <div class="overflow-hidden rounded-2xl bg-white shadow-sm">@include('partials.thumb', ['model' => $p, 'alt' => $p->name, 'icon' => '🎓', 'class' => 'h-36'])<div class="p-5"><span class="rounded-full bg-leaf-100 px-2 py-0.5 text-xs font-bold text-leaf-700">{{ $p->degree }}</span><h3 class="mt-2 font-semibold text-slate-900">{{ $p->name }}</h3><p class="text-xs text-slate-500">Akreditasi {{ $p->accreditation ?? '-' }}</p></div></div>
            @endforeach
        </div>
    </div>
</section>

<section class="mx-auto max-w-6xl px-4 py-14">
    <div class="flex items-end justify-between"><h2 class="font-serif text-2xl font-bold text-leaf-900">Fasilitas</h2><a href="{{ route('facilities.index') }}" class="text-sm font-semibold text-leaf-700 hover:underline">Semua →</a></div>
    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($facilities as $f)
            <div class="overflow-hidden rounded-2xl border border-leaf-100 bg-white shadow-sm">@include('partials.thumb', ['model' => $f, 'alt' => $f->name, 'icon' => '🏫', 'class' => 'h-36'])<div class="p-4"><h3 class="font-semibold">{{ $f->name }}</h3><p class="mt-1 line-clamp-3 text-sm text-slate-600">{{ $f->description }}</p></div></div>
        @endforeach
    </div>
</section>
@endsection
