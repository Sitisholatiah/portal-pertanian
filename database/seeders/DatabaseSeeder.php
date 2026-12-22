<?php

namespace Database\Seeders;

use App\Models\Commodity;
use App\Models\Facility;
use App\Models\Post;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pw = env('SEED_PASSWORD', 'password123');
        $admin = User::firstOrCreate(
            ['email' => 'admin@ipbl.test'],
            ['name' => 'Administrator', 'role' => 'admin', 'password' => $pw]
        );
        User::firstOrCreate(
            ['email' => 'editor@ipbl.test'],
            ['name' => 'Editor Konten', 'role' => 'editor', 'password' => $pw]
        );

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
            Setting::firstOrCreate(['key' => $k], ['value' => $v]);
        }

        foreach ([
            ['Agroteknologi', 'S1', 'Dr. Siti Aminah, M.P.', 'B', 'prodi_agroteknologi.jpg'],
            ['Agribisnis', 'S1', 'Dr. Budi Santoso, M.Si.', 'B', 'prodi_agribisnis.jpg'],
            ['Teknologi Hasil Pertanian', 'S1', 'Dr. Lina Marlina, M.T.', 'Baik', 'prodi_teknologi_hasil_pertanian.jpg'],
            ['Budidaya Tanaman Pangan', 'D3', 'Ir. Hasan Basri, M.P.', 'B', 'prodi_budidaya_tanaman_pangan.jpg'],
        ] as [$n, $d, $h, $a, $img]) {
            $program = StudyProgram::firstOrCreate(
                ['name' => $n],
                [
                    'degree' => $d,
                    'head' => $h,
                    'accreditation' => $a,
                    'description' => "Program studi $n membekali mahasiswa dengan kompetensi teori dan praktik lapangan di kebun percobaan.",
                ]
            );
            $this->attachSeedImage($program, $img);
        }

        foreach ([
            ['Kebun Percobaan 12 Hektare', 'Lahan praktik terpadu untuk tanaman pangan, hortikultura, dan perkebunan.', 'fasilitas_kebun_percobaan.jpg'],
            ['Laboratorium Tanah & Tanaman', 'Analisis tanah, nutrisi, dan kesehatan tanaman dengan peralatan modern.', 'fasilitas_lab_agronomi.jpg'],
            ['Rumah Kaca (Greenhouse)', 'Fasilitas budidaya terkendali untuk penelitian hortikultura.', 'fasilitas_greenhouse.jpg'],
            ['Perpustakaan Digital', 'Akses jurnal pertanian nasional dan internasional.', 'fasilitas_perpustakaan.jpg'],
        ] as [$n, $d, $img]) {
            $facility = Facility::firstOrCreate(['name' => $n], ['description' => $d]);
            $this->attachSeedImage($facility, $img);
        }

        foreach ([
            ['Padi Inpara 9', 'Oryza sativa', 'Pangan', 'A-01', 'Masa Tanam', 6.2, 'komoditas_padi_siam.jpg'],
            ['Jagung Hibrida', 'Zea mays', 'Pangan', 'A-02', 'Siap Panen', 8.5, 'komoditas_jagung_hibrida.jpg'],
            ['Cabai Rawit', 'Capsicum frutescens', 'Hortikultura', 'B-01', 'Masa Tanam', 9.0, 'komoditas_cabai_rawit.jpg'],
            ['Tomat Cherry', 'Solanum lycopersicum', 'Hortikultura', 'B-02', 'Sudah Panen', 25.0, 'komoditas_tomat_cherry.jpg'],
            ['Karet Klon PB 260', 'Hevea brasiliensis', 'Perkebunan', 'C-01', 'Masa Tanam', 1.8, 'komoditas_karet_unggul.jpg'],
            ['Kelapa Sawit Tenera', 'Elaeis guineensis', 'Perkebunan', 'C-02', 'Siap Panen', 20.0, 'komoditas_kelapa_sawit.jpg'],
            ['Jahe Merah', 'Zingiber officinale', 'Rempah & Obat', 'D-01', 'Persiapan Lahan', 12.0, 'komoditas_jahe_merah.jpg'],
            ['Kunyit', 'Curcuma longa', 'Rempah & Obat', 'D-02', 'Masa Tanam', 15.0, 'komoditas_kunyit.jpg'],
            ['Kencur', 'Kaempferia galanga', 'Rempah & Obat', 'D-03', 'Sudah Panen', 7.5, 'komoditas_kencur.jpg'],
        ] as [$n, $l, $c, $p, $s, $y, $img]) {
            $commodity = Commodity::firstOrCreate(
                ['name' => $n],
                [
                    'latin_name' => $l,
                    'category' => $c,
                    'plot' => $p,
                    'status' => $s,
                    'yield_per_ha' => $y,
                    'planting_date' => now()->subMonths(3),
                    'harvest_date' => now()->addMonths(2),
                    'is_published' => true,
                    'description' => "$n ($l) dibudidayakan di petak $p kebun percobaan sebagai bahan praktik dan penelitian mahasiswa.",
                ]
            );
            $this->attachSeedImage($commodity, $img);
        }

        foreach ([
            ['berita', 'Panen Raya Padi di Kebun Percobaan', 'Mahasiswa dan dosen memanen padi Inpara 9 pada lahan rawa kebun percobaan.', 'berita_panen_raya.jpg'],
            ['berita', 'Dosen Agroteknologi Raih Hibah Riset Nasional', 'Riset pengelolaan lahan rawa pasang surut mendapat pendanaan nasional.', 'berita_riset_gambut.jpg'],
            ['berita', 'Kunjungan Kelompok Tani ke Kebun Percobaan', 'Petani setempat belajar budidaya cabai dengan sistem irigasi tetes.', 'berita_kunjungan_tani.jpg'],
            ['pengumuman', 'Pendaftaran Mahasiswa Baru Gelombang 2 Dibuka', 'Pendaftaran gelombang 2 dibuka hingga akhir Januari 2027.', 'pengumuman_pmb.jpg'],
            ['pengumuman', 'Jadwal UAS Semester Ganjil 2026/2027', 'UAS dilaksanakan mulai pekan ketiga Januari 2027.', 'pengumuman_uas.jpg'],
            ['pengumuman', 'Libur Akhir Tahun Akademik', 'Kegiatan administrasi libur pada 24 Desember 2026 hingga 1 Januari 2027.', 'pengumuman_libur.jpg'],
        ] as $i => [$t, $title, $ex, $img]) {
            $post = Post::firstOrCreate(
                ['title' => $title],
                [
                    'type' => $t,
                    'excerpt' => $ex,
                    'body' => $ex."\n\nInformasi lengkap dapat dilihat di sekretariat institusi atau menghubungi kontak resmi yang tersedia pada halaman ini.",
                    'published_at' => now()->subDays($i + 1),
                    'user_id' => $admin->id,
                ]
            );
            $this->attachSeedImage($post, $img);
        }
    }

    /**
     * Unggah foto contoh ke disk default hanya bila belum ada, tanpa menimpa foto yang diunggah admin.
     */
    private function attachSeedImage(Model $model, string $filename): void
    {
        $isEmpty = empty($model->image);
        $isSeedPath = is_string($model->image) && str_starts_with($model->image, 'uploads/seed/');

        if (! $isEmpty && ! $isSeedPath) {
            return;
        }

        $path = $this->seedImage($filename);
        if ($path !== null && $model->image !== $path) {
            $model->update(['image' => $path]);
        }
    }

    private function seedImage(string $filename): ?string
    {
        $source = database_path('seeders/images/'.$filename);
        if (! is_file($source)) {
            return null;
        }

        $target = 'uploads/seed/'.$filename;
        $disk = Storage::disk(config('filesystems.default'));

        if (! $disk->exists($target)) {
            $contents = file_get_contents($source);
            if ($contents === false) {
                return null;
            }
            $disk->put($target, $contents);
        }

        return $target;
    }
}
