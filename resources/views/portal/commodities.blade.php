@extends('layouts.app')
@section('title', 'Katalog Komoditas Kebun Percobaan')
@section('content')
<div class="mx-auto max-w-6xl px-4 py-12">
    <h1 class="font-serif text-3xl font-bold text-leaf-900">Katalog Komoditas Kebun Percobaan</h1>
    <p class="mt-2 text-slate-600">Tanaman yang dibudidayakan di kebun percobaan untuk praktik dan penelitian.</p>
    <form method="GET" class="mt-6 grid gap-3 rounded-2xl bg-leaf-50 p-4 sm:grid-cols-4">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama / nama latin" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm sm:col-span-2">
        <select name="category" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"><option value="">Semua kategori</option>@foreach (\App\Models\Commodity::CATEGORIES as $c)<option @selected(request('category') === $c)>{{ $c }}</option>@endforeach</select>
        <select name="status" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"><option value="">Semua status</option>@foreach (\App\Models\Commodity::STATUSES as $c)<option @selected(request('status') === $c)>{{ $c }}</option>@endforeach</select>
        <button class="rounded-lg bg-leaf-600 px-4 py-2 text-sm font-semibold text-white hover:bg-leaf-700 sm:col-span-4 sm:justify-self-start">Terapkan</button>
    </form>
    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@forelse ($commodities as $commodity)@include('partials.commodity-card')@empty<p class="text-slate-500">Komoditas tidak ditemukan.</p>@endforelse</div>
    <div class="mt-8">{{ $commodities->links() }}</div>
</div>
@endsection
