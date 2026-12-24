@php
    $statusClasses = [
        'Siap Panen' => 'bg-accent-container text-on-accent-container',
        'Masa Tanam' => 'bg-success-container text-on-success-container',
        'Perawatan' => 'bg-success-container text-on-success-container',
        'Penelitian Aktif' => 'bg-surface-container text-on-surface-variant',
    ][$commodity->status] ?? 'bg-surface-container text-on-surface-variant';
    $plot = $fullPlot ?? false ? ($commodity->plot ?? '-') : \Illuminate\Support\Str::before($commodity->plot ?? '-', ' · ');
    $url = $commodity->image_url ?? null;
@endphp
<article class="flex h-full flex-col justify-between overflow-hidden rounded-md border border-outline-variant bg-surface shadow-sm">
    <div>
        <div class="aspect-[4/3] w-full overflow-hidden bg-surface-container">
            @if ($url)
                <img src="{{ $url }}" alt="{{ $commodity->name }}" loading="lazy" class="block h-full w-full object-cover object-center">
            @else
                <div class="flex h-full w-full items-center justify-center text-on-surface-variant">
                    @include('partials.icon', ['name' => 'eco', 'class' => 'h-10 w-10'])
                </div>
            @endif
        </div>
        <div class="flex flex-col gap-gutter-sm p-gutter-md md:p-gutter-lg">
            <div class="flex items-center justify-between gap-2">
                <span class="rounded-full bg-primary-container px-3 py-1 font-label text-label-md text-on-primary-container">{{ $commodity->category }}</span>
                <span class="rounded-full px-3 py-1 font-label text-label-sm {{ $statusClasses }}">{{ $commodity->status }}</span>
            </div>
            <header>
                <h3 class="font-headline text-headline-sm text-on-surface">{{ $commodity->name }}</h3>
                <p class="font-body text-body-sm italic text-on-surface-variant">{{ $commodity->latin_name }}</p>
            </header>
            <div class="flex items-center gap-1.5 text-on-surface-variant">
                @include('partials.icon', ['name' => 'grid_on', 'class' => 'h-4 w-4 shrink-0'])
                <span class="font-body text-body-sm">{{ $plot }}</span>
            </div>
            <a href="{{ route('commodities.show', $commodity->slug) }}" class="mt-1 inline-flex w-full items-center justify-center gap-2 rounded border border-outline-variant bg-surface-container-low px-4 py-2.5 text-primary transition-colors duration-state-change ease-state-change hover:bg-primary-container md:hidden">
                <span class="font-label text-label-lg">Lihat Detail</span>
                @include('partials.icon', ['name' => 'arrow_forward', 'class' => 'h-[18px] w-[18px]'])
            </a>
        </div>
    </div>
    <footer class="hidden px-gutter-lg pb-gutter-lg pt-2 md:block">
        <a href="{{ route('commodities.show', $commodity->slug) }}" class="inline-flex w-full items-center justify-center gap-2 rounded border border-outline-variant bg-surface-container-low px-4 py-2.5 text-primary transition-colors duration-state-change ease-state-change hover:bg-primary-container">
            <span class="font-label text-label-lg">Lihat Detail</span>
            @include('partials.icon', ['name' => 'arrow_forward', 'class' => 'h-[18px] w-[18px]'])
        </a>
    </footer>
</article>
