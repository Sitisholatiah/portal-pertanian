@extends('layouts.app')
@section('title', 'Program Studi')
@section('content')
<div class="mx-auto max-w-6xl px-4 py-12">
    <h1 class="font-serif text-3xl font-bold text-leaf-900">Program Studi</h1>
    <div class="mt-8 grid gap-5 md:grid-cols-2">
        @foreach ($programs as $p)
            <div class="overflow-hidden rounded-2xl border border-leaf-100 bg-white shadow-sm">
                @include('partials.thumb', ['model' => $p, 'alt' => $p->name, 'icon' => '🎓'])
                <div class="p-6"><span class="rounded-full bg-leaf-100 px-2 py-0.5 text-xs font-bold text-leaf-700">{{ $p->degree }}</span>
                    <h2 class="mt-2 text-lg font-semibold">{{ $p->name }}</h2><p class="mt-1 text-sm text-slate-600">{{ $p->description }}</p>
                    <p class="mt-3 text-xs text-slate-500">Ketua: {{ $p->head ?? '-' }} · Akreditasi {{ $p->accreditation ?? '-' }}</p></div>
            </div>
        @endforeach
    </div>
    <div class="mt-8">{{ $programs->links() }}</div>
</div>
@endsection
