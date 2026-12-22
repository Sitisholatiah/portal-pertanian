@extends('layouts.app')
@section('title', 'Fasilitas')
@section('content')
<div class="mx-auto max-w-6xl px-4 py-12">
    <h1 class="font-serif text-3xl font-bold text-leaf-900">Fasilitas</h1>
    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($facilities as $f)
            <div class="overflow-hidden rounded-2xl border border-leaf-100 bg-white shadow-sm">@include('partials.thumb', ['model' => $f, 'alt' => $f->name, 'icon' => '🏫'])<div class="p-4"><h2 class="font-semibold">{{ $f->name }}</h2><p class="mt-1 text-sm text-slate-600">{{ $f->description }}</p></div></div>
        @endforeach
    </div>
    <div class="mt-8">{{ $facilities->links() }}</div>
</div>
@endsection
