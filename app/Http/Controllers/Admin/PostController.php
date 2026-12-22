<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PostController extends CrudController
{
    protected function model(): string { return Post::class; }
    public function route(): string { return 'admin.posts'; }
    public function title(): string { return 'Berita & Pengumuman'; }

    public function columns(): array
    {
        return ['title' => 'Judul', 'type' => 'Jenis', 'published_at' => 'Terbit'];
    }

    protected function searchable(): array { return ['title']; }

    public function fields(): array
    {
        return [
            'type' => ['label' => 'Jenis', 'type' => 'select', 'options' => ['berita' => 'Berita', 'pengumuman' => 'Pengumuman']],
            'title' => ['label' => 'Judul', 'type' => 'text'],
            'slug' => ['label' => 'Slug (kosongkan untuk otomatis)', 'type' => 'text'],
            'excerpt' => ['label' => 'Ringkasan', 'type' => 'textarea', 'rows' => 2],
            'body' => ['label' => 'Isi', 'type' => 'textarea', 'rows' => 8],
            'image' => ['label' => 'Gambar (maks 2 MB)', 'type' => 'image'],
            'published_at' => ['label' => 'Tanggal terbit', 'type' => 'datetime'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'type' => ['required', Rule::in(['berita', 'pengumuman'])],
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'alpha_dash', 'max:200', Rule::unique('posts', 'slug')->ignore($item?->id)],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    protected function prepare(array $data, ?Model $item, Request $request): array
    {
        $data['published_at'] = $data['published_at'] ?? $item?->published_at ?? now();
        $data['user_id'] = $item?->user_id ?? $request->user()->id;

        return $data;
    }
}
