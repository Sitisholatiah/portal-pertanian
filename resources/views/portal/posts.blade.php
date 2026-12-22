@extends('layouts.app')
@section('title', $type === 'berita' ? 'Berita' : 'Pengumuman')
@section('content')
<div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md py-section-sm lg:px-gutter-lg">
    <section class="flex flex-col gap-gutter-md">
        <span class="font-label text-label-md text-primary">Pusat Informasi Kampus</span>
        <div class="flex flex-wrap items-end justify-between gap-gutter-md">
            <h1 class="font-display text-display-lg-mobile text-on-surface lg:text-display-lg">Berita &amp; Pengumuman</h1>
            <div class="inline-flex rounded border border-outline-variant bg-surface p-1">
                <a href="{{ route('news.index') }}" class="rounded-sm px-4 py-2 font-label text-label-md {{ $type === 'berita' ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:text-on-surface' }}">Berita Kampus</a>
                <a href="{{ route('announcements.index') }}" class="rounded-sm px-4 py-2 font-label text-label-md {{ $type === 'pengumuman' ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:text-on-surface' }}">Pengumuman Resmi</a>
            </div>
        </div>
    </section>

    @if ($type === 'berita')
        <section class="grid grid-cols-1 gap-gutter-lg md:grid-cols-3">
            @forelse ($posts as $post)
                @include('partials.post-card')
            @empty
                <p class="font-body text-body-md text-on-surface-variant">Belum ada berita.</p>
            @endforelse
        </section>
    @else
        <section class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface p-gutter-xl shadow-sm">
            @forelse ($posts as $post)
                <article class="flex flex-wrap items-center justify-between gap-gutter-md {{ ! $loop->last ? 'border-b border-outline-variant pb-gutter-md' : '' }}">
                    <div class="flex flex-col gap-1">
                        <div class="flex items-center gap-2">
                            <span class="font-label text-label-sm text-on-surface-variant">{{ $post->published_at?->translatedFormat('d F Y') }}</span>
                            @if ($loop->first)
                                <span class="rounded-full bg-accent-container px-2.5 py-0.5 font-label text-label-sm text-on-accent-container">Baru</span>
                            @endif
                        </div>
                        <h2 class="font-title text-title-lg text-on-surface">{{ $post->title }}</h2>
                        <p class="font-body text-body-sm text-on-surface-variant">{{ $post->excerpt }}</p>
                    </div>
                    <a href="{{ route('posts.show', $post) }}" class="shrink-0 rounded border border-outline-variant bg-surface-container-low px-4 py-2 font-label text-label-md text-primary hover:bg-primary-container">Baca Selengkapnya</a>
                </article>
            @empty
                <p class="font-body text-body-md text-on-surface-variant">Belum ada pengumuman.</p>
            @endforelse
        </section>
    @endif

    <div class="flex justify-center">{{ $posts->links() }}</div>
</div>
@endsection
