@extends('layouts.app')
@section('title', $type === 'berita' ? 'Berita' : 'Pengumuman')
@section('content')
<div class="mx-auto max-w-6xl px-4 py-12">
    <h1 class="font-serif text-3xl font-bold text-leaf-900">{{ $type === 'berita' ? 'Berita' : 'Pengumuman' }}</h1>
    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@forelse ($posts as $post)@include('partials.post-card')@empty<p class="text-slate-500">Belum ada data.</p>@endforelse</div>
    <div class="mt-8">{{ $posts->links() }}</div>
</div>
@endsection
