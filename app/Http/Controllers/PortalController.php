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
        return view('portal.home', [
            'news' => Post::published()->where('type', 'berita')->latest('published_at')->take(3)->get(),
            'announcements' => Post::published()->where('type', 'pengumuman')->latest('published_at')->take(5)->get(),
            'commodities' => Commodity::published()->latest('id')->take(4)->get(),
            'programs' => StudyProgram::orderBy('name')->get(),
            'facilities' => Facility::orderBy('name')->take(4)->get(),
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
        $q = Commodity::published()->orderBy('name');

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

        return view('portal.commodities', ['commodities' => $q->paginate(9)->withQueryString()]);
    }

    public function commodity(Commodity $commodity)
    {
        abort_unless($commodity->is_published, 404);

        return view('portal.commodity', [
            'commodity' => $commodity,
            'related' => Commodity::published()->where('category', $commodity->category)->whereKeyNot($commodity->id)->take(3)->get(),
        ]);
    }
}
