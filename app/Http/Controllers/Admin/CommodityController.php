<?php

namespace App\Http\Controllers\Admin;

use App\Models\Commodity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommodityController extends CrudController
{
    protected function model(): string { return Commodity::class; }
    public function route(): string { return 'admin.commodities'; }
    public function title(): string { return 'Katalog Komoditas Kebun'; }

    public function columns(): array
    {
        return ['name' => 'Komoditas', 'category' => 'Kategori', 'status' => 'Status', 'plot' => 'Petak'];
    }

    protected function searchable(): array { return ['name', 'latin_name']; }

    public function fields(): array
    {
        return [
            'name' => ['label' => 'Nama komoditas', 'type' => 'text'],
            'slug' => ['label' => 'Slug (kosongkan untuk otomatis)', 'type' => 'text'],
            'latin_name' => ['label' => 'Nama latin', 'type' => 'text'],
            'category' => ['label' => 'Kategori', 'type' => 'select', 'options' => \App\Models\Commodity::CATEGORIES],
            'plot' => ['label' => 'Petak / lokasi kebun', 'type' => 'text'],
            'status' => ['label' => 'Status', 'type' => 'select', 'options' => \App\Models\Commodity::STATUSES],
            'planting_date' => ['label' => 'Tanggal tanam', 'type' => 'date'],
            'harvest_date' => ['label' => 'Perkiraan panen', 'type' => 'date'],
            'yield_per_ha' => ['label' => 'Hasil (ton/ha)', 'type' => 'number', 'step' => '0.01'],
            'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 5],
            'image' => ['label' => 'Foto (maks 2 MB)', 'type' => 'image'],
            'is_published' => ['label' => 'Tampilkan di halaman publik', 'type' => 'checkbox'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'alpha_dash', 'max:160', Rule::unique('commodities', 'slug')->ignore($item?->id)],
            'latin_name' => ['nullable', 'string', 'max:150'],
            'category' => ['required', Rule::in(\App\Models\Commodity::CATEGORIES)],
            'plot' => ['nullable', 'string', 'max:50'],
            'status' => ['required', Rule::in(\App\Models\Commodity::STATUSES)],
            'planting_date' => ['nullable', 'date'],
            'harvest_date' => ['nullable', 'date', 'after_or_equal:planting_date'],
            'yield_per_ha' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
