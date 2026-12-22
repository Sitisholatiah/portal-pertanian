@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
@php
    $s = \App\Models\Setting::allKeyed();
    $disk = \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'));
    $heroUrl = ! empty($s['hero_image']) ? $disk->url($s['hero_image']) : null;
    $rectorUrl = ! empty($s['rector_image']) ? $disk->url($s['rector_image']) : null;
@endphp

<section class="bg-surface-tint py-section-sm">
    <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-gutter-xl px-gutter-md lg:grid-cols-12 lg:px-gutter-lg">
        <div class="flex flex-col gap-gutter-lg lg:col-span-6">
            <div class="inline-flex items-center gap-gutter-sm self-start rounded-full bg-accent-container px-3 py-1 text-on-accent-container">
                @include('partials.icon', ['name' => 'verified', 'class' => 'h-4 w-4'])
                <span class="font-label text-label-md">Kampus Pertanian Tropis &amp; Lahan Basah</span>
            </div>
            <h1 class="font-display text-display-lg-mobile text-on-surface text-balance lg:text-display-lg">{{ $s['hero_title'] ?? '' }}</h1>
            <p class="max-w-prose font-body text-body-lg text-pretty text-on-surface-variant">{{ $s['hero_subtitle'] ?? '' }}</p>
            <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
                <a href="{{ route('commodities.index') }}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded bg-primary px-6 py-3 text-on-primary shadow-sm transition-colors duration-state-change ease-state-change hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <span class="font-label text-label-lg">Jelajahi Kebun Percobaan</span>
                </a>
                <a href="{{ route('programs.index') }}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded border border-primary bg-surface px-6 py-3 text-primary transition-colors duration-state-change ease-state-change hover:bg-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <span class="font-label text-label-lg">Program Studi</span>
                </a>
            </div>
        </div>
        <div class="lg:col-span-6">
            <div class="overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-md">
                @if ($heroUrl)
                    <img src="{{ $heroUrl }}" alt="Kampus dan Kebun Percobaan Institut Pertanian Banua Lestari di Kalimantan Selatan" class="aspect-video w-full object-cover">
                @endif
            </div>
        </div>
    </div>
</section>

<section class="border-y border-outline-variant bg-surface py-section-lg">
    <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-gutter-xl px-gutter-md lg:grid-cols-12 lg:px-gutter-lg">
        <div class="lg:col-span-4">
            <div class="overflow-hidden rounded-md border border-outline-variant bg-surface-container-low shadow-sm">
                @if ($rectorUrl)
                    <img src="{{ $rectorUrl }}" alt="{{ $s['greeting_name'] ?? '' }}, Rektor Institut Pertanian Banua Lestari" class="aspect-[3/4] w-full object-cover">
                @endif
            </div>
        </div>
        <div class="flex flex-col gap-gutter-lg lg:col-span-8">
            <div class="flex flex-col gap-gutter-sm">
                <span class="font-label text-label-md text-primary">Sambutan Rektor</span>
                <h2 class="font-headline text-headline-lg-mobile text-balance text-on-surface lg:text-headline-lg">Membangun Ketahanan Pangan dari Lahan Rawa dan Tropis</h2>
            </div>
            <p class="max-w-prose font-body text-body-lg text-pretty text-on-surface-variant">{{ $s['greeting'] ?? '' }}</p>
            <div class="flex flex-col">
                <span class="font-title text-title-md text-on-surface">{{ $s['greeting_name'] ?? '' }}</span>
                <span class="font-body text-body-sm text-on-surface-variant">Rektor Institut Pertanian Banua Lestari</span>
            </div>
            <div class="flex items-start gap-gutter-md rounded-md border border-outline-variant bg-surface-tint p-gutter-lg">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-accent text-on-accent">
                    @include('partials.icon', ['name' => 'lightbulb', 'class' => 'h-[22px] w-[22px]'])
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <h3 class="font-title text-title-md text-on-surface">Visi Institut</h3>
                    <p class="font-body text-body-md text-pretty text-on-surface-variant">{{ $s['vision'] ?? '' }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-surface-tint py-section-lg">
    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md lg:px-gutter-lg">
        <div class="flex flex-wrap items-end justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-primary">Kebun Percobaan Banjarbaru</span>
                <h2 class="font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">Katalog Komoditas Unggulan</h2>
            </div>
            <a href="{{ route('commodities.index') }}" class="inline-flex items-center gap-2 font-label text-label-lg text-primary transition-colors duration-state-change ease-state-change hover:text-primary-hover">
                <span>Lihat Semua Komoditas</span>
                @include('partials.icon', ['name' => 'arrow_forward', 'class' => 'h-[18px] w-[18px]'])
            </a>
        </div>
        <div class="grid grid-cols-1 gap-gutter-lg sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($commodities as $commodity)
                @include('partials.commodity-card')
            @endforeach
        </div>
    </div>
</section>

<section class="border-y border-outline-variant bg-surface py-section-lg">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-gutter-xl px-gutter-md lg:grid-cols-12 lg:px-gutter-lg">
        <div class="flex flex-col gap-gutter-lg lg:col-span-8">
            <div class="flex items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-primary">Kabar Kampus</span>
                    <h2 class="font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">Berita Terbaru</h2>
                </div>
                <a href="{{ route('news.index') }}" class="font-label text-label-lg text-primary hover:text-primary-hover">Semua Berita</a>
            </div>
            <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-3">
                @foreach ($news as $post)
                    @include('partials.post-card', ['compact' => true])
                @endforeach
            </div>
        </div>
        <aside class="flex flex-col gap-gutter-lg lg:col-span-4">
            <div class="flex items-end justify-between">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-primary">Informasi Resmi</span>
                    <h2 class="font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">Pengumuman</h2>
                </div>
                <a href="{{ route('announcements.index') }}" class="font-label text-label-lg text-primary hover:text-primary-hover">Arsip</a>
            </div>
            <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-tint p-gutter-lg">
                @foreach ($announcements as $a)
                    <a href="{{ route('posts.show', $a) }}" class="group flex flex-col gap-gutter-xs {{ ! $loop->last ? 'border-b border-outline-variant pb-gutter-md' : '' }}">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-label text-label-sm text-on-surface-variant">{{ $a->published_at?->translatedFormat('d F Y') }}</span>
                            @if ($loop->first)
                                <span class="rounded-full bg-accent-container px-2.5 py-0.5 font-label text-label-sm text-on-accent-container">Baru</span>
                            @endif
                        </div>
                        <h3 class="font-title text-title-md text-on-surface transition-colors duration-state-change group-hover:text-primary">{{ $a->title }}</h3>
                    </a>
                @endforeach
            </div>
        </aside>
    </div>
</section>

<section class="bg-surface-tint py-section-lg">
    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md lg:px-gutter-lg">
        <div class="flex flex-wrap items-end justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-primary">Pendidikan Vokasi &amp; Sarjana</span>
                <h2 class="font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">Program Studi</h2>
            </div>
            <a href="{{ route('programs.index') }}" class="font-label text-label-lg text-primary hover:text-primary-hover">Kurikulum Lengkap</a>
        </div>
        <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-2 lg:grid-cols-4">
            @foreach ($programs as $p)
                @php($short = explode('||', $p->description ?? '')[0] ?? '')
                <a href="{{ route('programs.index') }}" class="flex h-full flex-col gap-gutter-sm rounded-md border border-outline-variant bg-surface p-gutter-lg shadow-sm transition-colors duration-state-change ease-state-change hover:border-primary hover:shadow-md">
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded-full {{ $p->degree === 'D3' ? 'bg-primary-container text-on-primary-container' : 'bg-accent-container text-on-accent-container' }} px-3 py-1 font-label text-label-md">{{ $p->degree === 'D3' ? 'Diploma 3' : 'Sarjana (S1)' }}</span>
                        <span class="font-label text-label-sm text-on-surface-variant">Akreditasi {{ $p->accreditation ?? '-' }}</span>
                    </div>
                    <h3 class="font-title text-title-lg text-on-surface">{{ $p->name }}</h3>
                    <p class="font-body text-body-md text-pretty text-on-surface-variant">{{ $short }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="border-t border-outline-variant bg-surface py-section-lg">
    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md lg:px-gutter-lg">
        <div class="flex flex-wrap items-end justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-primary">Sarana Pembelajaran &amp; Riset</span>
                <h2 class="font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">Fasilitas Kampus</h2>
            </div>
            <a href="{{ route('facilities.index') }}" class="font-label text-label-lg text-primary hover:text-primary-hover">Lihat Semua Fasilitas</a>
        </div>
        <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-2 lg:grid-cols-4">
            @foreach ($facilities as $f)
                @php($short = explode('||', $f->description ?? '')[0] ?? '')
                <article class="flex h-full flex-col overflow-hidden rounded-md border border-outline-variant bg-surface-container-low shadow-sm">
                    @include('partials.thumb', ['model' => $f, 'alt' => $f->name, 'class' => 'aspect-[4/3]'])
                    <div class="flex flex-col gap-gutter-xs p-gutter-md">
                        <h3 class="font-title text-title-md text-on-surface">{{ $f->name }}</h3>
                        <p class="font-body text-body-sm text-pretty text-on-surface-variant">{{ $short }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
