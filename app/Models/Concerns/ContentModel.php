<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Slug unik otomatis + URL gambar (disk lokal "public" atau Supabase Storage via S3). */
trait ContentModel
{
    abstract protected function slugSource(): string;

    protected static function bootContentModel(): void
    {
        static::saving(function ($m) {
            if ($m->exists && $m->slug && ! $m->isDirty('slug')) {
                return;
            }
            $base = Str::slug($m->slug ?: $m->{$m->slugSource()}) ?: 'item';
            $slug = $base;
            $i = 2;
            while (static::where('slug', $slug)
                ->when($m->exists, fn ($q) => $q->whereKeyNot($m->getKey()))
                ->exists()) {
                $slug = $base.'-'.$i++;
            }
            $m->slug = $slug;
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::disk(config('filesystems.default'))->url($this->image) : null;
    }
}
