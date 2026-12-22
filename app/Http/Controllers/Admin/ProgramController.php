<?php

namespace App\Http\Controllers\Admin;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProgramController extends CrudController
{
    protected function model(): string { return StudyProgram::class; }
    public function route(): string { return 'admin.programs'; }
    public function title(): string { return 'Program Studi'; }

    public function columns(): array
    {
        return ['name' => 'Program Studi', 'degree' => 'Jenjang', 'accreditation' => 'Akreditasi'];
    }

    protected function searchable(): array { return ['name']; }

    public function fields(): array
    {
        return [
            'name' => ['label' => 'Nama program studi', 'type' => 'text'],
            'slug' => ['label' => 'Slug (kosongkan untuk otomatis)', 'type' => 'text'],
            'degree' => ['label' => 'Jenjang', 'type' => 'select', 'options' => ['D3' => 'D3', 'D4' => 'D4', 'S1' => 'S1', 'S2' => 'S2']],
            'head' => ['label' => 'Ketua program studi', 'type' => 'text'],
            'accreditation' => ['label' => 'Akreditasi', 'type' => 'text'],
            'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 5],
            'image' => ['label' => 'Foto (maks 2 MB)', 'type' => 'image'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'alpha_dash', 'max:160', Rule::unique('study_programs', 'slug')->ignore($item?->id)],
            'degree' => ['required', Rule::in(['D3', 'D4', 'S1', 'S2'])],
            'head' => ['nullable', 'string', 'max:150'],
            'accreditation' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
