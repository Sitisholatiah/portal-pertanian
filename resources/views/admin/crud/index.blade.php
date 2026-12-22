@extends('admin.layout')
@section('title', $c->title())
@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET"><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari..." class="rounded-lg border border-slate-300 px-3 py-2 text-sm"></form>
    <a href="{{ route($c->route().'.create') }}" class="rounded-lg bg-leaf-600 px-4 py-2 text-sm font-semibold text-white hover:bg-leaf-700">+ Tambah</a>
</div>
<div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="bg-leaf-50 text-xs uppercase text-slate-500"><tr>@foreach ($c->columns() as $label)<th class="px-4 py-3">{{ $label }}</th>@endforeach<th class="px-4 py-3 text-right">Aksi</th></tr></thead>
        <tbody class="divide-y">
        @forelse ($items as $item)
            <tr>@foreach ($c->columns() as $col => $label)@php($v = $item->$col)<td class="max-w-xs truncate px-4 py-3">{{ $v instanceof \DateTimeInterface ? $v->format('d M Y') : \Illuminate\Support\Str::limit((string) $v, 60) }}</td>@endforeach
                <td class="whitespace-nowrap px-4 py-3 text-right">
                    <a href="{{ route($c->route().'.edit', $item->id) }}" class="font-semibold text-leaf-700 hover:underline">Ubah</a>
                    <form method="POST" action="{{ route($c->route().'.destroy', $item->id) }}" class="inline" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="ml-3 font-semibold text-red-600 hover:underline">Hapus</button></form>
                </td></tr>
        @empty
            <tr><td colspan="{{ count($c->columns()) + 1 }}" class="px-4 py-8 text-center text-slate-500">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
