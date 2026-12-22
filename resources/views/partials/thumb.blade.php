@php($url = $model->image_url ?? null)
<div class="{{ $class ?? 'w-full aspect-video' }} w-full overflow-hidden bg-surface-container">
    @if ($url)
        <img src="{{ $url }}" alt="{{ $alt ?? '' }}" loading="lazy" class="h-full w-full object-cover">
    @else
        <div class="flex h-full w-full items-center justify-center text-on-surface-variant">
            @include('partials.icon', ['name' => $icon ?? 'eco', 'class' => 'h-10 w-10'])
        </div>
    @endif
</div>
