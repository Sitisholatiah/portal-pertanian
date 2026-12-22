<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commodity;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'Berita & Pengumuman' => Post::count(),
                'Komoditas' => Commodity::count(),
                'Program Studi' => StudyProgram::count(),
                'Pengguna' => User::count(),
            ],
            'recentCommodities' => Commodity::published()->latest('id')->take(4)->get(),
        ]);
    }
}
