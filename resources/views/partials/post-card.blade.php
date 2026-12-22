<a href="{{ route('posts.show', $post) }}" class="group block overflow-hidden rounded-2xl border border-leaf-100 bg-white shadow-sm transition hover:shadow-md">
    @include('partials.thumb', ['model' => $post, 'alt' => $post->title, 'icon' => '📰'])
    <div class="p-4">
        <p class="text-xs font-semibold uppercase tracking-wide text-leaf-600">{{ ucfirst($post->type) }} · {{ $post->published_at?->translatedFormat('d M Y') }}</p>
        <h3 class="mt-1 font-semibold text-slate-900 group-hover:text-leaf-700">{{ $post->title }}</h3>
        <p class="mt-1 line-clamp-2 text-sm text-slate-600">{{ $post->excerpt }}</p>
    </div>
</a>
