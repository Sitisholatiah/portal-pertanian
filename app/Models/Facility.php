<?php

namespace App\Models;

use App\Models\Concerns\ContentModel;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use ContentModel;

    protected $fillable = ['name', 'slug', 'description', 'image'];

    protected function slugSource(): string
    {
        return 'name';
    }
}
