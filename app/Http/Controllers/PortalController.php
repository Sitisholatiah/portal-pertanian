<?php

namespace App\Http\Controllers;

use App\Models\Commodity;
use App\Models\Facility;
use App\Models\Post;
use App\Models\Setting;
use App\Models\StudyProgram;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function home()
    {
        $featuredCommodities = ['Padi Siam Unus', 'Jeruk Banjar', 'Nanas Tamban', 'Karet Klon PB 260'];
        $featuredFacilities = ['Laboratorium Agronomi', 'Smart Greenhouse', 'Kebun Percobaan 12 Ha', 'Perpustakaan & Arsip Riset'];
        $featuredPrograms = ['Budidaya Tanaman Perkebunan', 'Agronomi Lahan Basah', 'Agribisnis Tropis', 'Teknologi Hasil Pertanian'];

        $byFeatured = function ($items, array $names) {
            return $items->sortBy(fn ($item) => array_search($item->name, $names, true) === false ? PHP_INT_MAX : array_search($item->name, $names, true))->values();
        };

        return view('portal.home', [
            'news' => Post::published()->where('type', 'berita')->latest('published_at')->take(3)->get(),
            'announcements' => Post::published()->where('type', 'pengumuman')->latest('published_at')->take(4)->get(),
            'commodities' => $byFeatured(Commodity::published()->get(), $featuredCommodities)->take(4),
            'programs' => $byFeatured(StudyProgram::orderBy('name')->get(), $featuredPrograms)->take(4),
            'facilities' => $byFeatured(Facility::orderBy('name')->get(), $featuredFacilities)->take(4),
        ]);
    }

    public function about()
    {
        return view('portal.about');
    }

    public function posts(Request $request, string $type)
    {
        $posts = Post::published()->where('type', $type)->latest('published_at')->paginate(9);

        return view('portal.posts', compact('posts', 'type'));
    }

    public function post(Post $post)
    {
        abort_if($post->published_at === null || $post->published_at->isFuture(), 404);

        return view('portal.post', [
            'post' => $post,
            'related' => Post::published()->where('type', $post->type)->whereKeyNot($post->id)->latest('published_at')->take(3)->get(),
        ]);
    }

    public function programs()
    {
        return view('portal.programs', ['programs' => StudyProgram::orderBy('name')->paginate(12)]);
    }

    public function facilities()
    {
        return view('portal.facilities', ['facilities' => Facility::orderBy('name')->paginate(12)]);
    }

    /** Modul khusus: katalog komoditas kebun percobaan (cari + filter kategori/status). */
    public function commodities(Request $request)
    {
        $featured = ['Padi Siam Unus', 'Jeruk Banjar', 'Nanas Tamban', 'Karet Klon PB 260', 'Cabai Rawit Hiyung', 'Kelapa Dalam Banua'];
        $cases = implode(' ', array_map(fn ($i) => "WHEN ? THEN {$i}", array_keys($featured)));

        $q = Commodity::published()->orderByRaw("CASE name {$cases} ELSE ".count($featured)." END", $featured)->orderBy('name');

        if ($s = trim((string) $request->query('q'))) {
            $q->where(function ($w) use ($s) {
                $like = '%'.mb_strtolower($s).'%';
                $w->whereRaw('LOWER(name) LIKE ?', [$like])->orWhereRaw('LOWER(latin_name) LIKE ?', [$like]);
            });
        }
        if (in_array($request->query('category'), Commodity::CATEGORIES, true)) {
            $q->where('category', $request->query('category'));
        }
        if (in_array($request->query('status'), Commodity::STATUSES, true)) {
            $q->where('status', $request->query('status'));
        }

        return view('portal.commodities', ['commodities' => $q->paginate(6)->withQueryString()]);
    }

    public function commodity(Commodity $commodity)
    {
        abort_unless($commodity->is_published, 404);

        $featured = ['Cabai Rawit Hiyung', 'Nanas Tamban', 'Jeruk Banjar'];
        $all = Commodity::published()->whereKeyNot($commodity->id)->get();
        $related = collect($featured)->map(fn ($name) => $all->firstWhere('name', $name))->filter();
        if ($related->count() < 3) {
            $related = $related->concat($all->where('category', $commodity->category)->diff($related))->take(3);
        }

        return view('portal.commodity', [
            'commodity' => $commodity,
            'related' => $related->values(),
        ]);
    }
}
