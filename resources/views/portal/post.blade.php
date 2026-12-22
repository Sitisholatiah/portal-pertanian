@extends('layouts.app')
@section('title', $post->title)
@section('content')
@php
    $topics = [
        'Tim Riset IPBL Uji Pupuk Hayati pada Lahan Gambut Barito' => 'Riset & Inovasi',
        'Panen Raya Padi Siam Unus Bersama Petani Mitra' => 'Kebun Percobaan',
        'Seminar Nasional Agroteknologi Tropis Digelar di Banjarbaru' => 'Akademik',
        'Kunjungan Kelompok Tani ke Kebun Percobaan' => 'Pengabdian',
    ];
    $topic = $topics[$post->title] ?? ($post->type === 'berita' ? 'Berita Kampus' : 'Pengumuman Resmi');
    $paragraphs = array_values(array_filter(preg_split('/\|\||\R{2,}/', trim($post->body ?? '')) ?: [], fn ($p) => trim($p) !== ''));
@endphp
<div class="mx-auto flex max-w-4xl flex-col gap-gutter-xl px-gutter-md py-section-sm lg:px-gutter-lg">
    <a href="{{ $post->type === 'berita' ? route('news.index') : route('announcements.index') }}" class="inline-flex items-center gap-1.5 self-start font-label text-label-lg text-primary hover:text-primary-hover">
        @include('partials.icon', ['name' => 'arrow_back', 'class' => 'h-[18px] w-[18px]'])
        <span>{{ $post->type === 'berita' ? 'Kembali ke Daftar Berita' : 'Kembali ke Daftar Pengumuman' }}</span>
    </a>

    <article class="flex flex-col gap-gutter-lg rounded-lg border border-outline-variant bg-surface p-gutter-xl shadow-sm">
        <header class="flex flex-col gap-gutter-sm">
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <span class="rounded-full bg-primary-container px-3 py-1 font-label text-label-md text-on-primary-container">{{ $topic }}</span>
                <span class="font-body text-body-sm text-on-surface-variant">{{ $post->published_at?->translatedFormat('d F Y') }} · Humas IPBL</span>
            </div>
            <h1 class="font-display text-display-lg-mobile text-balance text-on-surface lg:text-display-lg">{{ $post->title }}</h1>
        </header>

        @if ($post->image_url)
            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="aspect-video w-full rounded-md border border-outline-variant object-cover">
        @endif

        <div class="flex max-w-prose flex-col gap-gutter-md">
            @foreach ($paragraphs as $i => $paragraph)
                <p class="font-body text-pretty {{ $i === 0 ? 'text-body-lg text-on-surface' : 'text-body-md text-on-surface-variant' }}">{{ trim($paragraph) }}</p>
            @endforeach
        </div>
    </article>
</div>
@endsection
