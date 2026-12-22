@extends('layouts.app')
@section('title', 'Fasilitas Kampus')
@section('content')
<div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md py-section-sm lg:px-gutter-lg">
    <section class="flex flex-col gap-gutter-sm">
        <span class="font-label text-label-md text-primary">Sarana Akademik &amp; Penelitian</span>
        <h1 class="font-display text-display-lg-mobile text-on-surface lg:text-display-lg">Fasilitas Kampus</h1>
        <p class="max-w-prose font-body text-body-lg text-on-surface-variant">Infrastruktur laboratorium modern, rumah kaca pintar, dan kebun percobaan seluas 12 hektar untuk mendukung praktikum mahasiswa dan riset dosen.</p>
    </section>

    <section class="grid grid-cols-1 gap-gutter-lg md:grid-cols-2">
        @foreach ($facilities as $f)
            @php($parts = explode('||', $f->description ?? ''))
            <article class="flex h-full flex-col overflow-hidden rounded-md border border-outline-variant bg-surface shadow-sm">
                @include('partials.thumb', ['model' => $f, 'alt' => $f->name, 'class' => 'aspect-[4/3]'])
                <div class="flex flex-col gap-gutter-xs p-gutter-lg">
                    @if (! empty($parts[2]))
                        <span class="font-label text-label-sm text-primary">{{ $parts[2] }}</span>
                    @endif
                    <h2 class="font-headline text-headline-sm text-on-surface">{{ $f->name }}</h2>
                    <p class="font-body text-body-md text-pretty text-on-surface-variant">{{ $parts[1] ?? $parts[0] ?? '' }}</p>
                </div>
            </article>
        @endforeach
    </section>

    <div class="flex justify-center">{{ $facilities->links() }}</div>
</div>
@endsection
