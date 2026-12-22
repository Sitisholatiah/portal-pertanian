@php
    $compact = $compact ?? false;
    $topics = [
        'Tim Riset IPBL Uji Pupuk Hayati pada Lahan Gambut Barito' => 'Riset',
        'Panen Raya Padi Siam Unus Bersama Petani Mitra' => 'Kebun Percobaan',
        'Seminar Nasional Agroteknologi Tropis Digelar di Banjarbaru' => 'Akademik',
        'Kunjungan Kelompok Tani ke Kebun Percobaan' => 'Pengabdian',
    ];
    $topic = $topics[$post->title] ?? ($post->type === 'berita' ? 'Berita' : 'Pengumuman');
@endphp
<article class="{{ $compact ? 'bg-surface-container-low' : 'bg-surface shadow-sm' }} flex h-full flex-col overflow-hidden rounded-md border border-outline-variant">
    @include('partials.thumb', ['model' => $post, 'alt' => $post->title, 'class' => 'aspect-video'])
    @if ($compact)
        <div class="flex flex-1 flex-col gap-gutter-sm p-gutter-md">
            <span class="font-label text-label-sm text-on-surface-variant">{{ $post->published_at?->translatedFormat('d F Y') }}</span>
            <h3 class="font-title text-title-md text-on-surface"><a href="{{ route('posts.show', $post) }}" class="hover:text-primary">{{ $post->title }}</a></h3>
            <p class="font-body text-body-sm text-pretty text-on-surface-variant">{{ $post->excerpt }}</p>
        </div>
    @else
        <div class="flex flex-1 flex-col justify-between gap-gutter-sm p-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-primary">{{ $post->published_at?->translatedFormat('d F Y') }} · {{ $topic }}</span>
                <h2 class="font-headline text-headline-sm text-on-surface">{{ $post->title }}</h2>
                <p class="font-body text-body-sm text-pretty text-on-surface-variant">{{ $post->excerpt }}</p>
            </div>
            <a href="{{ route('posts.show', $post) }}" class="inline-flex items-center gap-1.5 pt-2 font-label text-label-lg text-primary hover:text-primary-hover">
                <span>Baca Selengkapnya</span>
                @include('partials.icon', ['name' => 'arrow_forward', 'class' => 'h-[18px] w-[18px]'])
            </a>
        </div>
    @endif
</article>
