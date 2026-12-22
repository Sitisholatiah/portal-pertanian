<?php

namespace Database\Seeders;

use App\Models\Commodity;
use App\Models\Facility;
use App\Models\Post;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pw = env('SEED_PASSWORD', 'password123');
        $admin = User::updateOrCreate(['email' => 'admin@ipbl.test'], ['name' => 'Administrator', 'role' => 'admin', 'password' => $pw]);
        User::updateOrCreate(['email' => 'editor@ipbl.test'], ['name' => 'Editor Konten', 'role' => 'editor', 'password' => $pw]);

        $settings = [
            'site_name' => 'Institut Pertanian Banua Lestari',
            'hero_title' => 'Mencetak Insan Pertanian Unggul untuk Ketahanan Pangan',
            'hero_subtitle' => 'Pendidikan, riset, dan kebun percobaan terpadu di jantung Kalimantan Selatan.',
            'greeting_name' => 'Prof. Dr. Ir. Rahmat Hidayat, M.Sc.',
            'greeting' => "Selamat datang di portal resmi Institut Pertanian Banua Lestari. Kami berkomitmen menghadirkan pendidikan tinggi pertanian yang adaptif, berbasis riset, dan dekat dengan petani.\n\nMelalui kebun percobaan, mahasiswa belajar langsung dari lahan, dan hasilnya dapat dimanfaatkan masyarakat luas.",
            'vision' => 'Menjadi institut pertanian terdepan di lahan basah tropis yang unggul dalam pendidikan, riset, dan pengabdian pada tahun 2035.',
            'mission' => "Menyelenggarakan pendidikan pertanian yang berkualitas dan berkarakter.\nMengembangkan riset terapan pertanian lahan basah dan berkelanjutan.\nMemberdayakan petani melalui pengabdian dan alih teknologi.\nMengelola kebun percobaan sebagai laboratorium hidup.",
            'address' => 'Jl. Pertanian No. 1, Banjarbaru, Kalimantan Selatan',
            'phone' => '(0511) 000-0000',
            'email' => 'info@ipbl.test',
        ];
        foreach ($settings as $k => $v) {
            Setting::updateOrCreate(['key' => $k], ['value' => $v]);
        }

        foreach ([
            ['Agroteknologi', 'S1', 'Dr. Siti Aminah, M.P.', 'B'],
            ['Agribisnis', 'S1', 'Dr. Budi Santoso, M.Si.', 'B'],
            ['Teknologi Hasil Pertanian', 'S1', 'Dr. Lina Marlina, M.T.', 'Baik'],
            ['Budidaya Tanaman Pangan', 'D3', 'Ir. Hasan Basri, M.P.', 'B'],
        ] as [$n, $d, $h, $a]) {
            StudyProgram::firstOrCreate(['name' => $n], ['degree' => $d, 'head' => $h, 'accreditation' => $a,
                'description' => "Program studi $n membekali mahasiswa dengan kompetensi teori dan praktik lapangan di kebun percobaan."]);
        }

        foreach ([
            ['Kebun Percobaan 12 Hektare', 'Lahan praktik terpadu untuk tanaman pangan, hortikultura, dan perkebunan.'],
            ['Laboratorium Tanah & Tanaman', 'Analisis tanah, nutrisi, dan kesehatan tanaman dengan peralatan modern.'],
            ['Rumah Kaca (Greenhouse)', 'Fasilitas budidaya terkendali untuk penelitian hortikultura.'],
            ['Perpustakaan Digital', 'Akses jurnal pertanian nasional dan internasional.'],
        ] as [$n, $d]) {
            Facility::firstOrCreate(['name' => $n], ['description' => $d]);
        }

        foreach ([
            ['Padi Inpara 9', 'Oryza sativa', 'Pangan', 'A-01', 'Masa Tanam', 6.2],
            ['Jagung Hibrida', 'Zea mays', 'Pangan', 'A-02', 'Siap Panen', 8.5],
            ['Cabai Rawit', 'Capsicum frutescens', 'Hortikultura', 'B-01', 'Masa Tanam', 9.0],
            ['Tomat Cherry', 'Solanum lycopersicum', 'Hortikultura', 'B-02', 'Sudah Panen', 25.0],
            ['Karet Klon PB 260', 'Hevea brasiliensis', 'Perkebunan', 'C-01', 'Masa Tanam', 1.8],
            ['Kelapa Sawit Tenera', 'Elaeis guineensis', 'Perkebunan', 'C-02', 'Siap Panen', 20.0],
            ['Jahe Merah', 'Zingiber officinale', 'Rempah & Obat', 'D-01', 'Persiapan Lahan', 12.0],
            ['Kunyit', 'Curcuma longa', 'Rempah & Obat', 'D-02', 'Masa Tanam', 15.0],
            ['Kencur', 'Kaempferia galanga', 'Rempah & Obat', 'D-03', 'Sudah Panen', 7.5],
        ] as [$n, $l, $c, $p, $s, $y]) {
            Commodity::firstOrCreate(['name' => $n], ['latin_name' => $l, 'category' => $c, 'plot' => $p, 'status' => $s,
                'yield_per_ha' => $y, 'planting_date' => now()->subMonths(3), 'harvest_date' => now()->addMonths(2), 'is_published' => true,
                'description' => "$n ($l) dibudidayakan di petak $p kebun percobaan sebagai bahan praktik dan penelitian mahasiswa."]);
        }

        foreach ([
            ['berita', 'Panen Raya Padi di Kebun Percobaan', 'Mahasiswa dan dosen memanen padi Inpara 9 pada lahan rawa kebun percobaan.'],
            ['berita', 'Dosen Agroteknologi Raih Hibah Riset Nasional', 'Riset pengelolaan lahan rawa pasang surut mendapat pendanaan nasional.'],
            ['berita', 'Kunjungan Kelompok Tani ke Kebun Percobaan', 'Petani setempat belajar budidaya cabai dengan sistem irigasi tetes.'],
            ['pengumuman', 'Pendaftaran Mahasiswa Baru Gelombang 2 Dibuka', 'Pendaftaran gelombang 2 dibuka hingga akhir Januari 2027.'],
            ['pengumuman', 'Jadwal UAS Semester Ganjil 2026/2027', 'UAS dilaksanakan mulai pekan ketiga Januari 2027.'],
            ['pengumuman', 'Libur Akhir Tahun Akademik', 'Kegiatan administrasi libur pada 24 Desember 2026 hingga 1 Januari 2027.'],
        ] as $i => [$t, $title, $ex]) {
            Post::firstOrCreate(['title' => $title], ['type' => $t, 'excerpt' => $ex, 'body' => $ex."\n\nInformasi lengkap dapat dilihat di sekretariat institusi atau menghubungi kontak resmi yang tersedia pada halaman ini.",
                'published_at' => now()->subDays($i + 1), 'user_id' => $admin->id]);
        }
    }
}
