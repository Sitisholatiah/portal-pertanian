@extends('layouts.app')
@section('title', 'Katalog Komoditas Kebun Percobaan')
@section('content')
<div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md py-section-sm lg:px-gutter-lg">
    <section class="flex flex-col gap-gutter-sm">
        <span class="font-label text-label-md text-primary">Modul Utama · Kebun Percobaan Banjarbaru</span>
        <h1 class="font-display text-display-lg-mobile text-balance text-on-surface lg:text-display-lg">Katalog Komoditas Kebun Percobaan</h1>
        <p class="max-w-prose font-body text-body-lg text-pretty text-on-surface-variant">Pantau varietas tanaman pangan, hortikultura tropis, dan perkebunan yang sedang dibudidayakan serta diteliti di petak kebun percobaan kampus.</p>
    </section>

    <form method="GET" action="{{ route('commodities.index') }}" class="rounded-md border border-outline-variant bg-surface p-gutter-lg shadow-sm">
        <div class="grid grid-cols-1 items-end gap-gutter-md lg:grid-cols-12">
            <div class="lg:col-span-5">
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Cari Komoditas</span>
                    <div class="relative flex items-center">
                        @include('partials.icon', ['name' => 'search', 'class' => 'pointer-events-none absolute left-3.5 h-5 w-5 text-on-surface-variant'])
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, nama latin, atau petak..." class="w-full rounded border border-outline bg-surface py-2.5 pl-11 pr-4 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary-container">
                    </div>
                </label>
            </div>
            <div class="lg:col-span-3">
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Kategori</span>
                    <select name="category" class="w-full rounded border border-outline bg-surface px-4 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container">
                        <option value="">Semua Kategori</option>
                        @foreach (\App\Models\Commodity::CATEGORIES as $c)
                            <option value="{{ $c }}" @selected(request('category') === $c)>{{ $c }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <div class="lg:col-span-3">
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Status Budidaya</span>
                    <select name="status" class="w-full rounded border border-outline bg-surface px-4 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container">
                        <option value="">Semua Status</option>
                        @foreach (\App\Models\Commodity::STATUSES as $s)
                            <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <div class="flex gap-gutter-sm lg:col-span-1">
                <button type="submit" class="hidden">Terapkan</button>
                <a href="{{ route('commodities.index') }}" class="w-full rounded border border-outline-variant bg-surface-container-low px-3 py-2.5 text-center font-label text-label-md text-on-surface transition-colors duration-state-change hover:bg-primary-container">Reset</a>
            </div>
        </div>
    </form>

    <div class="flex items-center justify-between">
        <span class="font-body text-body-md text-on-surface-variant">Menampilkan {{ $commodities->count() }} dari {{ $commodities->total() }} komoditas</span>
        <span class="font-label text-label-md text-on-surface-variant">Halaman {{ $commodities->currentPage() }} dari {{ $commodities->lastPage() }}</span>
    </div>

    <section aria-label="Daftar Komoditas" class="grid grid-cols-1 gap-gutter-md items-stretch md:grid-cols-2 md:gap-gutter-lg lg:grid-cols-3">
        @forelse ($commodities as $commodity)
            @include('partials.commodity-card', ['fullPlot' => true])
        @empty
            <p class="font-body text-body-md text-on-surface-variant">Komoditas tidak ditemukan.</p>
        @endforelse
    </section>

    @if ($commodities->lastPage() > 1)
        <nav aria-label="Paginasi Katalog" class="flex flex-wrap items-center justify-center gap-gutter-sm pt-gutter-md">
            @if ($commodities->onFirstPage())
                <span class="inline-flex items-center gap-1 rounded border border-outline-variant bg-surface px-4 py-2 font-label text-label-md text-on-surface-variant opacity-50">Sebelumnya</span>
            @else
                <a href="{{ $commodities->previousPageUrl() }}" class="inline-flex items-center gap-1 rounded border border-outline-variant bg-surface px-4 py-2 font-label text-label-md text-on-surface transition-colors duration-state-change hover:bg-primary-container">Sebelumnya</a>
            @endif
            @foreach ($commodities->getUrlRange(1, $commodities->lastPage()) as $page => $url)
                <a href="{{ $url }}" @if ($page === $commodities->currentPage()) aria-current="page" @endif class="flex h-10 w-10 items-center justify-center rounded font-label text-label-md tabular-nums {{ $page === $commodities->currentPage() ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface text-on-surface transition-colors duration-state-change hover:bg-primary-container' }}">{{ $page }}</a>
            @endforeach
            @if ($commodities->hasMorePages())
                <a href="{{ $commodities->nextPageUrl() }}" class="inline-flex items-center gap-1 rounded border border-outline-variant bg-surface px-4 py-2 font-label text-label-md text-on-surface transition-colors duration-state-change hover:bg-primary-container">Berikutnya</a>
            @else
                <span class="inline-flex items-center gap-1 rounded border border-outline-variant bg-surface px-4 py-2 font-label text-label-md text-on-surface-variant opacity-50">Berikutnya</span>
            @endif
        </nav>
    @endif
</div>
@endsection
