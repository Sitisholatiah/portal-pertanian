<a href="{{ route('commodities.show', $commodity) }}" class="group block overflow-hidden rounded-2xl border border-leaf-100 bg-white shadow-sm transition hover:shadow-md">
    @include('partials.thumb', ['model' => $commodity, 'alt' => $commodity->name])
    <div class="p-4">
        <div class="flex items-center justify-between gap-2">
            <span class="rounded-full bg-leaf-100 px-2 py-0.5 text-xs font-semibold text-leaf-700">{{ $commodity->category }}</span>
            <span class="rounded-full bg-wheat-100 px-2 py-0.5 text-xs font-semibold text-amber-800">{{ $commodity->status }}</span>
        </div>
        <h3 class="mt-2 font-semibold text-slate-900 group-hover:text-leaf-700">{{ $commodity->name }}</h3>
        <p class="text-sm italic text-slate-500">{{ $commodity->latin_name }}</p>
        <p class="mt-1 text-xs text-slate-500">Petak {{ $commodity->plot ?? '-' }}</p>
    </div>
</a>
