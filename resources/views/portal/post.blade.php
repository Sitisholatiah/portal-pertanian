@extends('layouts.app')
@section('title', $post->title)
@section('content')
<article class="mx-auto max-w-3xl px-4 py-12">
    <p class="text-xs font-semibold uppercase tracking-wide text-leaf-600">{{ ucfirst($post->type) }} · {{ $post->published_at?->translatedFormat('d F Y') }}</p>
    <h1 class="mt-2 font-serif text-3xl font-bold text-leaf-900">{{ $post->title }}</h1>
    @if ($post->image_url)<img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="mt-6 w-full rounded-2xl object-cover">@endif
    <div class="mt-6 space-y-4 leading-relaxed text-slate-700">@foreach (preg_split("/\n{2,}/", $post->body) as $p)<p>{{ $p }}</p>@endforeach</div>
</article>
@if ($related->isNotEmpty())
<section class="mx-auto max-w-6xl px-4 pb-8"><h2 class="font-serif text-xl font-bold text-leaf-900">Lainnya</h2><div class="mt-4 grid gap-5 sm:grid-cols-3">@foreach ($related as $post)@include('partials.post-card')@endforeach</div></section>
@endif
@endsection
