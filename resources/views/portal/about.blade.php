@extends('layouts.app')
@section('title', 'Visi & Misi')
@section('content')
@php($s = \App\Models\Setting::allKeyed())
<div class="mx-auto max-w-3xl px-4 py-12">
    <h1 class="font-serif text-3xl font-bold text-leaf-900">Visi &amp; Misi</h1>
    <h2 class="mt-8 font-serif text-xl font-bold text-leaf-700">Visi</h2>
    <p class="mt-2 text-slate-700">{{ $s['vision'] ?? '' }}</p>
    <h2 class="mt-8 font-serif text-xl font-bold text-leaf-700">Misi</h2>
    <ol class="mt-2 list-decimal space-y-2 pl-5 text-slate-700">@foreach (array_filter(explode("\n", $s['mission'] ?? '')) as $m)<li>{{ $m }}</li>@endforeach</ol>
</div>
@endsection
