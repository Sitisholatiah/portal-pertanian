<?php

namespace App\Models;

use App\Models\Concerns\ContentModel;
use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    use ContentModel;

    protected $fillable = ['name', 'slug', 'degree', 'head', 'accreditation', 'description', 'curriculum', 'image'];

    protected function slugSource(): string
    {
        return 'name';
    }
}
