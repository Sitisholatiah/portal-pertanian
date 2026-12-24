@extends('layouts.app')
@section('title', 'Program Studi')
@section('content')
@php
    $degrees = [
        'Budidaya Tanaman Perkebunan' => 'A.Md.P.',
        'Teknologi Hasil Pertanian' => 'S.T.P.',
    ];
@endphp
<div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md py-section-sm lg:px-gutter-lg">
    <section class="flex flex-col gap-gutter-sm">
        <span class="font-label text-label-md text-primary">Pendidikan Tinggi Pertanian</span>
        <h1 class="font-display text-display-lg-mobile text-on-surface lg:text-display-lg">Program Studi D3 &amp; S1</h1>
        <p class="max-w-prose font-body text-body-lg text-on-surface-variant">Kurikulum berbasis praktik lapangan di kebun percobaan dan riset terapan untuk menyiapkan lulusan siap kerja di sektor agronomi dan agribisnis modern.</p>
    </section>

    <section class="grid grid-cols-1 gap-gutter-lg md:grid-cols-2">
        @foreach ($programs as $p)
            @php
                $parts = explode('||', $p->description ?? '');
                $long = $parts[1] ?? $parts[0] ?? '';
                $semesters = $p->degree === 'D3' ? '6 Semester' : '8 Semester';
                $gelar = $degrees[$p->name] ?? ($p->degree === 'D3' ? 'A.Md.P.' : 'S.P.');
                $degreeBadge = $p->degree === 'D3' ? 'Diploma 3 (Vokasi)' : 'Sarjana (S1)';
            @endphp
            <article id="prodi-{{ $p->slug }}" x-data="{ open: false, curriculum: @js(nl2br(e($p->curriculum ?? ''))) }" class="flex flex-col justify-between gap-gutter-md rounded-md border border-outline-variant bg-surface p-gutter-xl shadow-sm">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="rounded-full {{ $p->degree === 'D3' ? 'bg-primary-container text-on-primary-container' : 'bg-accent-container text-on-accent-container' }} px-3 py-1 font-label text-label-md">{{ $degreeBadge }}</span>
                        <span class="font-label text-label-sm text-on-surface-variant">Akreditasi {{ $p->accreditation ?? '-' }} · {{ $semesters }}</span>
                    </div>
                    <h2 class="font-headline text-headline-md text-on-surface">{{ $p->name }}</h2>
                    <p class="font-body text-body-md text-pretty text-on-surface-variant">{{ $long }}</p>
                </div>
                <div class="flex items-center justify-between border-t border-outline-variant pt-gutter-md">
                    <span class="font-body text-body-sm text-on-surface-variant">Gelar: {{ $gelar }}</span>
                    @if (filled($p->curriculum))
                        <button type="button" @click="open = !open" :aria-expanded="open" aria-controls="kurikulum-{{ $p->slug }}" class="font-label text-label-lg text-primary hover:text-primary-hover">
                            <span x-text="open ? 'Tutup Kurikulum ↑' : 'Lihat Kurikulum →'">Lihat Kurikulum →</span>
                        </button>
                    @endif
                </div>
                @if (filled($p->curriculum))
                    <div id="kurikulum-{{ $p->slug }}" x-show="open" x-cloak class="rounded border border-outline-variant bg-surface-container-low p-gutter-md">
                        <h3 class="font-label text-label-md text-primary">Kurikulum</h3>
                        <div x-html="curriculum" class="mt-2 font-body text-body-sm text-pretty text-on-surface-variant"></div>
                    </div>
                @endif
            </article>
        @endforeach
    </section>

    <div class="flex justify-center">{{ $programs->links() }}</div>
</div>
@endsection
