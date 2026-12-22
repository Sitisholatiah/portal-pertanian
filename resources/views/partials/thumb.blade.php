@php($url = $model->image_url ?? null)
<div class="{{ $class ?? 'h-44' }} w-full overflow-hidden bg-gradient-to-br from-leaf-100 to-leaf-200">
    @if ($url)
        <img src="{{ $url }}" alt="{{ $alt ?? '' }}" loading="lazy" class="h-full w-full object-cover">
    @else
        <div class="flex h-full items-center justify-center text-4xl">{{ $icon ?? '🌾' }}</div>
    @endif
</div>
