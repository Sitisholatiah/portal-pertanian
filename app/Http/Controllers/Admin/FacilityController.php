<?php

namespace App\Http\Controllers\Admin;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FacilityController extends CrudController
{
    protected function model(): string { return Facility::class; }
    public function route(): string { return 'admin.facilities'; }
    public function title(): string { return 'Fasilitas'; }

    public function columns(): array
    {
        return ['name' => 'Fasilitas', 'description' => 'Deskripsi'];
    }

    protected function searchable(): array { return ['name']; }

    public function fields(): array
    {
        return [
            'name' => ['label' => 'Nama fasilitas', 'type' => 'text'],
            'slug' => ['label' => 'Slug (kosongkan untuk otomatis)', 'type' => 'text'],
            'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 4],
            'image' => ['label' => 'Foto (maks 2 MB)', 'type' => 'image'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'alpha_dash', 'max:160', Rule::unique('facilities', 'slug')->ignore($item?->id)],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
