@extends('admin.layout')
@section('title', $c->title())
@section('topbar-action')
    <a href="{{ route($c->route().'.create') }}" aria-label="Tambah" class="inline-flex shrink-0 items-center gap-1.5 rounded bg-primary px-3 py-2 font-label text-label-md text-on-primary hover:bg-primary-hover sm:px-4">
        @include('partials.icon', ['name' => 'add', 'class' => 'h-[18px] w-[18px]'])
        <span class="hidden sm:inline">Tambah</span>
    </a>
@endsection
@section('content')
<div class="flex flex-col gap-gutter-lg">
    <form method="GET" class="flex flex-wrap items-center gap-gutter-sm rounded-md border border-outline-variant bg-surface p-gutter-lg shadow-sm">
        <div class="relative flex min-w-[220px] flex-1 items-center">
            @include('partials.icon', ['name' => 'search', 'class' => 'pointer-events-none absolute left-3.5 h-5 w-5 text-on-surface-variant'])
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari..." class="w-full rounded border border-outline bg-surface py-2.5 pl-11 pr-4 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary-container">
        </div>
        <button type="submit" class="rounded border border-outline-variant bg-surface-container-low px-4 py-2.5 font-label text-label-md text-on-surface hover:bg-primary-container">Cari</button>
        @if (request('q'))<a href="{{ route($c->route().'.index') }}" class="rounded px-3 py-2.5 font-label text-label-md text-primary hover:text-primary-hover">Reset</a>@endif
    </form>

    <div class="overflow-hidden rounded-md border border-outline-variant bg-surface shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-outline-variant bg-surface-container-low">
                        @foreach ($c->columns() as $label)
                            <th class="px-gutter-lg py-3 font-label text-label-md text-on-surface">{{ $label }}</th>
                        @endforeach
                        <th class="px-gutter-lg py-3 text-right font-label text-label-md text-on-surface">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($items as $item)
                        <tr>
                            @foreach ($c->columns() as $col => $label)
                                @php($v = $item->$col)
                                <td class="max-w-xs truncate px-gutter-lg py-3 font-body text-body-md text-on-surface-variant">{{ $v instanceof \DateTimeInterface ? $v->format('d M Y') : \Illuminate\Support\Str::limit((string) $v, 60) }}</td>
                            @endforeach
                            <td class="whitespace-nowrap px-gutter-lg py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route($c->route().'.edit', $item->id) }}" class="rounded border border-outline-variant bg-surface-container-low px-3 py-1.5 font-label text-label-sm text-primary hover:bg-primary-container">Ubah</a>
                                    <form method="POST" action="{{ route($c->route().'.destroy', $item->id) }}" class="inline" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded bg-error-container px-3 py-1.5 font-label text-label-sm text-on-error-container">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($c->columns()) + 1 }}" class="px-gutter-lg py-8 text-center font-body text-body-md text-on-surface-variant">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $items->links() }}</div>
</div>
@endsection
