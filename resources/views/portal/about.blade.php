@extends('layouts.app')
@section('title', 'Visi & Misi')
@section('content')
@php($s = \App\Models\Setting::allKeyed())
@php($missions = array_values(array_filter(array_map('trim', explode("\n", $s['mission'] ?? '')))))
@php($missionIcons = ['school', 'biotech', 'handshake', 'eco'])
<div class="py-section-sm">
    <div class="mx-auto flex max-w-5xl flex-col gap-gutter-xl px-gutter-md lg:px-gutter-lg">
        <section class="flex flex-col gap-gutter-sm">
            <span class="font-label text-label-md text-primary">Tentang Institut</span>
            <h1 class="font-display text-display-lg-mobile text-on-surface lg:text-display-lg">Visi, Misi &amp; Nilai Akademik</h1>
            <p class="max-w-prose font-body text-body-lg text-on-surface-variant">Arah strategis Institut Pertanian Banua Lestari dalam memajukan pendidikan tinggi pertanian berkelanjutan di Kalimantan Selatan.</p>
        </section>

        <section class="flex flex-col gap-gutter-md rounded-lg bg-hijau-hutan p-gutter-lg text-on-primary shadow-md lg:p-gutter-xl">
            <div class="inline-flex items-center gap-gutter-sm self-start rounded-full bg-accent px-3 py-1 text-on-accent">
                @include('partials.icon', ['name' => 'lightbulb', 'class' => 'h-4 w-4'])
                <span class="font-label text-label-md">Visi 2035</span>
            </div>
            <h2 class="font-headline text-headline-lg-mobile text-balance text-on-primary lg:text-headline-lg">“{{ $s['vision'] ?? '' }}”</h2>
        </section>

        <section class="flex flex-col gap-gutter-lg rounded-lg border border-outline-variant bg-surface p-gutter-lg shadow-sm lg:p-gutter-xl">
            <h2 class="font-headline text-headline-md text-on-surface">Misi Institut</h2>
            <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-2">
                @forelse ($missions as $i => $mission)
                    <div class="flex flex-col gap-gutter-xs rounded-md border border-outline-variant bg-surface-tint p-gutter-lg">
                        @include('partials.icon', ['name' => $missionIcons[$i % count($missionIcons)], 'class' => 'h-6 w-6 text-primary'])
                        <h3 class="font-title text-title-md text-on-surface">Misi {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</h3>
                        <p class="font-body text-body-md text-on-surface-variant">{{ $mission }}</p>
                    </div>
                @empty
                    <p class="font-body text-body-md text-on-surface-variant">Belum ada data misi.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
