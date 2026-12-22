@extends('layouts.app')
@section('title', $commodity->name)
@section('content')
@php
    $statusClasses = [
        'Siap Panen' => 'bg-accent-container text-on-accent-container',
        'Masa Tanam' => 'bg-success-container text-on-success-container',
        'Perawatan' => 'bg-success-container text-on-success-container',
        'Penelitian Aktif' => 'bg-surface-container text-on-surface-variant',
    ][$commodity->status] ?? 'bg-surface-container text-on-surface-variant';
@endphp
<div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md py-section-sm lg:px-gutter-lg">
    <a href="{{ route('commodities.index') }}" class="inline-flex items-center gap-1.5 self-start font-label text-label-lg text-primary hover:text-primary-hover">
        @include('partials.icon', ['name' => 'arrow_back', 'class' => 'h-[18px] w-[18px]'])
        <span>Kembali ke Katalog Komoditas</span>
    </a>

    <section class="grid grid-cols-1 items-start gap-gutter-xl rounded-lg border border-outline-variant bg-surface p-gutter-xl shadow-sm lg:grid-cols-12">
        <div class="lg:col-span-6">
            <div class="overflow-hidden rounded-md border border-outline-variant bg-surface-container">
                @if ($commodity->image_url)
                    <img src="{{ $commodity->image_url }}" alt="{{ $commodity->name }} di {{ \Illuminate\Support\Str::before($commodity->plot ?? '', ' · ') }}" class="block aspect-[4/3] w-full object-cover object-center">
                @else
                    <div class="flex aspect-[4/3] w-full items-center justify-center text-on-surface-variant">
                        @include('partials.icon', ['name' => 'eco', 'class' => 'h-10 w-10'])
                    </div>
                @endif
            </div>
        </div>

        <div class="flex flex-col gap-gutter-lg lg:col-span-6">
            <div class="flex flex-col gap-gutter-xs">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="rounded-full bg-primary-container px-3 py-1 font-label text-label-md text-on-primary-container">{{ $commodity->category }}</span>
                    <span class="rounded-full px-3 py-1 font-label text-label-sm {{ $statusClasses }}">{{ $commodity->status }}</span>
                </div>
                <h1 class="font-display text-display-lg-mobile text-on-surface lg:text-display-lg">{{ $commodity->name }}</h1>
                <p class="font-body text-title-md italic text-on-surface-variant">{{ $commodity->latin_name }}</p>
            </div>

            <div class="grid grid-cols-2 gap-gutter-md rounded-md border border-outline-variant bg-surface-tint p-gutter-lg">
                <div class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-on-surface-variant">Status Budidaya</span>
                    <span class="font-title text-title-md text-on-surface">{{ $commodity->status }}</span>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-on-surface-variant">Lokasi Petak</span>
                    <span class="font-title text-title-md text-on-surface">{{ $commodity->plot ?? '-' }}</span>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-on-surface-variant">Tanggal Tanam</span>
                    <span class="font-title text-title-md tabular-nums text-on-surface">{{ $commodity->planting_date?->translatedFormat('d F Y') ?? '-' }}</span>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-on-surface-variant">Perkiraan Panen</span>
                    <span class="font-title text-title-md tabular-nums text-on-surface">{{ $commodity->harvest_date?->translatedFormat('d F Y') ?? '-' }}</span>
                </div>
                <div class="col-span-2 flex items-center justify-between border-t border-outline-variant pt-gutter-sm">
                    <span class="font-label text-label-md text-on-surface-variant">Estimasi Hasil Panen</span>
                    <span class="font-headline text-headline-sm tabular-nums text-primary">{{ $commodity->yield_per_ha !== null ? number_format($commodity->yield_per_ha, 1, ',', '.').' ton/ha' : '-' }}</span>
                </div>
            </div>

            <div class="flex flex-col gap-gutter-sm">
                <h2 class="font-title text-title-lg text-on-surface">Deskripsi Agronomi</h2>
                <p class="font-body text-body-md text-pretty text-on-surface-variant">{{ $commodity->description }}</p>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="flex flex-col gap-gutter-lg pt-gutter-md">
            <div class="flex flex-wrap items-end justify-between gap-gutter-md">
                <h2 class="font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">Komoditas Sekategori</h2>
                <a href="{{ route('commodities.index') }}" class="font-label text-label-lg text-primary hover:text-primary-hover">Lihat Semua</a>
            </div>
            <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-3">
                @foreach ($related as $item)
                    @include('partials.commodity-card', ['commodity' => $item])
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
