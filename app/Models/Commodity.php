<?php

namespace App\Models;

use App\Models\Concerns\ContentModel;
use Illuminate\Database\Eloquent\Model;

class Commodity extends Model
{
    use ContentModel;

    protected $fillable = ['name', 'slug', 'latin_name', 'category', 'plot', 'status', 'planting_date', 'harvest_date', 'yield_per_ha', 'description', 'image', 'is_published'];

    protected $casts = ['planting_date' => 'date', 'harvest_date' => 'date', 'is_published' => 'boolean'];

    public const CATEGORIES = ['Pangan' => 'Pangan', 'Hortikultura' => 'Hortikultura', 'Perkebunan' => 'Perkebunan', 'Rempah & Obat' => 'Rempah & Obat'];
    public const STATUSES = ['Persiapan Lahan' => 'Persiapan Lahan', 'Masa Tanam' => 'Masa Tanam', 'Perawatan' => 'Perawatan', 'Siap Panen' => 'Siap Panen', 'Sudah Panen' => 'Sudah Panen', 'Penelitian Aktif' => 'Penelitian Aktif'];

    public function scopePublished($q)
    {
        return $q->where('is_published', true);
    }
    protected function slugSource(): string
    {
        return 'name';
    }
}
