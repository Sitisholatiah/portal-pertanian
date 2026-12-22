@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @foreach ($stats as $label => $n)<div class="rounded-2xl bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">{{ $label }}</p><p class="mt-1 text-3xl font-bold text-leaf-700">{{ $n }}</p></div>@endforeach
</div>
<p class="mt-6 text-sm text-slate-500">Halo, {{ auth()->user()->name }}. Anda masuk sebagai <b>{{ auth()->user()->role }}</b>.</p>
@endsection
