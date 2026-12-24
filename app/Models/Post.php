<?php

namespace App\Models;

use App\Models\Concerns\ContentModel;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use ContentModel;

    protected $fillable = ['type', 'title', 'slug', 'excerpt', 'body', 'image', 'published_at', 'user_id'];

    protected $casts = ['published_at' => 'datetime'];

    public function scopePublished($q)
    {
        return $q->where('published_at', '<=', now());
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    protected function slugSource(): string
    {
        return 'title';
    }
}
