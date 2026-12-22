@extends('layouts.app')
@section('title', $commodity->name)
@section('content')
<div class="mx-auto max-w-5xl px-4 py-12">
    <a href="{{ route('commodities.index') }}" class="text-sm font-semibold text-leaf-700 hover:underline">← Katalog</a>
    <div class="mt-4 grid gap-8 md:grid-cols-2">
        <div class="overflow-hidden rounded-2xl">@include('partials.thumb', ['model' => $commodity, 'alt' => $commodity->name, 'class' => 'h-72 md:h-96'])</div>
        <div>
            <span class="rounded-full bg-leaf-100 px-2 py-0.5 text-xs font-semibold text-leaf-700">{{ $commodity->category }}</span>
            <h1 class="mt-2 font-serif text-3xl font-bold text-leaf-900">{{ $commodity->name }}</h1>
            <p class="italic text-slate-500">{{ $commodity->latin_name }}</p>
            <dl class="mt-6 grid grid-cols-2 gap-3 text-sm">
                <div class="rounded-xl bg-leaf-50 p-3"><dt class="text-slate-500">Status</dt><dd class="font-semibold">{{ $commodity->status }}</dd></div>
                <div class="rounded-xl bg-leaf-50 p-3"><dt class="text-slate-500">Petak</dt><dd class="font-semibold">{{ $commodity->plot ?? '-' }}</dd></div>
                <div class="rounded-xl bg-leaf-50 p-3"><dt class="text-slate-500">Tanggal tanam</dt><dd class="font-semibold">{{ $commodity->planting_date?->translatedFormat('d M Y') ?? '-' }}</dd></div>
                <div class="rounded-xl bg-leaf-50 p-3"><dt class="text-slate-500">Perkiraan panen</dt><dd class="font-semibold">{{ $commodity->harvest_date?->translatedFormat('d M Y') ?? '-' }}</dd></div>
                <div class="col-span-2 rounded-xl bg-leaf-50 p-3"><dt class="text-slate-500">Hasil</dt><dd class="font-semibold">{{ $commodity->yield_per_ha !== null ? $commodity->yield_per_ha.' ton/ha' : '-' }}</dd></div>
            </dl>
            <p class="mt-6 leading-relaxed text-slate-700">{{ $commodity->description }}</p>
        </div>
    </div>
    @if ($related->isNotEmpty())<h2 class="mt-12 font-serif text-xl font-bold text-leaf-900">Komoditas sekategori</h2><div class="mt-4 grid gap-5 sm:grid-cols-3">@foreach ($related as $commodity)@include('partials.commodity-card')@endforeach</div>@endif
</div>
@endsection
