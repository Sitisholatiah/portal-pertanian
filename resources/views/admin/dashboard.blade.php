@extends('admin.layout')
@section('title', 'Dashboard')
@section('topbar-action')
    <a href="{{ route('admin.commodities.create') }}" aria-label="Tambah Komoditas" class="inline-flex shrink-0 items-center gap-1.5 rounded bg-primary px-3 py-2 font-label text-label-md text-on-primary hover:bg-primary-hover sm:px-4">
        @include('partials.icon', ['name' => 'add', 'class' => 'h-[18px] w-[18px]'])
        <span class="hidden sm:inline">Tambah Komoditas</span>
    </a>
@endsection
@section('content')
<div class="flex flex-col gap-gutter-xl">
    <section aria-label="Ringkasan Statistik" class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($stats as $label => $n)
            <div class="flex flex-col gap-1 rounded-md border border-outline-variant bg-surface p-gutter-lg shadow-sm">
                <span class="font-label text-label-sm text-on-surface-variant">{{ $label }}</span>
                <span class="font-headline text-headline-lg tabular-nums text-on-surface">{{ $n }}</span>
                <span class="font-body text-body-sm text-on-surface-variant">Data terbaru dari database</span>
            </div>
        @endforeach
    </section>

    <section class="overflow-hidden rounded-md border border-outline-variant bg-surface shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-gutter-sm border-b border-outline-variant p-gutter-lg">
            <h2 class="font-title text-title-lg text-on-surface">Daftar Komoditas Aktif</h2>
            <span class="font-body text-body-sm text-on-surface-variant">Menampilkan {{ $recentCommodities->count() }} entri terbaru</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-outline-variant bg-surface-container-low">
                        <th class="px-gutter-lg py-3 font-label text-label-md text-on-surface">Komoditas</th>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-on-surface">Kategori</th>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-on-surface">Petak</th>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-on-surface">Status</th>
                        <th class="px-gutter-lg py-3 text-right font-label text-label-md text-on-surface">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($recentCommodities as $commodity)
                        @php($badge = ['Siap Panen' => 'bg-accent-container text-on-accent-container', 'Masa Tanam' => 'bg-success-container text-on-success-container', 'Perawatan' => 'bg-success-container text-on-success-container'][$commodity->status] ?? 'bg-surface-container text-on-surface-variant')
                        <tr>
                            <td class="px-gutter-lg py-3">
                                <div class="flex flex-col">
                                    <span class="font-title text-title-md text-on-surface">{{ $commodity->name }}</span>
                                    <span class="font-body text-body-sm italic text-on-surface-variant">{{ $commodity->latin_name }}</span>
                                </div>
                            </td>
                            <td class="px-gutter-lg py-3 font-body text-body-md text-on-surface-variant">{{ $commodity->category }}</td>
                            <td class="px-gutter-lg py-3 font-body text-body-md tabular-nums text-on-surface">{{ \Illuminate\Support\Str::before($commodity->plot ?? '-', ' · ') }}</td>
                            <td class="px-gutter-lg py-3"><span class="rounded-full px-2.5 py-1 font-label text-label-sm {{ $badge }}">{{ $commodity->status }}</span></td>
                            <td class="px-gutter-lg py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.commodities.edit', $commodity->id) }}" class="rounded border border-outline-variant bg-surface-container-low px-3 py-1.5 font-label text-label-sm text-primary hover:bg-primary-container">Ubah</a>
                                    <form method="POST" action="{{ route('admin.commodities.destroy', $commodity->id) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button type="submit" class="rounded bg-error-container px-3 py-1.5 font-label text-label-sm text-on-error-container">Hapus</button></form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-gutter-lg py-8 text-center font-body text-body-md text-on-surface-variant">Belum ada komoditas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <p class="font-body text-body-sm text-on-surface-variant">Halo, {{ auth()->user()->name }}. Anda masuk sebagai <b>{{ auth()->user()->role }}</b>.</p>
</div>
@endsection
