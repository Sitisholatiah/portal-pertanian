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
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    private const DESIGN_IMAGES = [
        'berita_panen_raya.jpg',
        'berita_riset_gambut.jpg',
        'berita_seminar_agrotek.jpg',
        'fasilitas_greenhouse.jpg',
        'fasilitas_kebun_percobaan.jpg',
        'fasilitas_lab_agronomi.jpg',
        'fasilitas_perpustakaan.jpg',
        'hero_kampus_banua.jpg',
        'komoditas_cabai_rawit.jpg',
        'komoditas_jeruk_banjar.jpg',
        'komoditas_karet_unggul.jpg',
        'komoditas_kelapa_dalam.jpg',
        'komoditas_nanas_tamban.jpg',
        'komoditas_padi_siam.jpg',
        'rektor_portrait.jpg',
    ];

    public function run(): void
    {
        foreach (self::DESIGN_IMAGES as $filename) {
            $this->seedImage($filename);
        }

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
            'site_name' => ['Institut Pertanian Banua Lestari', null],
            'hero_title' => ['Menumbuhkan Inovasi Pertanian Berkelanjutan di Bumi Banua', 'Mencetak Insan Pertanian Unggul untuk Ketahanan Pangan'],
            'hero_subtitle' => ['Institut Pertanian Banua Lestari mencetak sarjana dan ahli madya pertanian yang memadukan riset agronomi modern dengan kearifan ekologi lahan rawa Kalimantan Selatan.', 'Pendidikan, riset, dan kebun percobaan terpadu di jantung Kalimantan Selatan.'],
            'hero_image' => ['uploads/seed/hero_kampus_banua.jpg', null],
            'rector_image' => ['uploads/seed/rektor_portrait.jpg', null],
            'greeting_name' => ['Prof. Dr. Ir. H. Ahmad Fauzi, M.Si.', 'Prof. Dr. Ir. Rahmat Hidayat, M.Sc.'],
            'greeting' => ['"Selamat datang di portal resmi Institut Pertanian Banua Lestari. Melalui kebun percobaan terpadu dan laboratorium agronomi, kami mendorong mahasiswa dan peneliti untuk melahirkan solusi nyata bagi petani Kalimantan Selatan dan kemandirian pangan nasional."', null],
            'vision' => ['Menjadi pusat unggulan pendidikan tinggi dan riset pertanian lahan basah serta hortikultura tropis yang berkelanjutan, inovatif, dan berdaya saing di tingkat nasional pada tahun 2035.', 'Menjadi institut pertanian terdepan di lahan basah tropis yang unggul dalam pendidikan, riset, dan pengabdian pada tahun 2035.'],
            'mission' => [
                "Pendidikan Vokasi & Sarjana Bermutu|Menyelenggarakan pendidikan tinggi pertanian yang memadukan penguasaan teori agronomi dengan praktik langsung di kebun percobaan.\nRiset Lahan Basah & Varietas Lokal|Mengembangkan penelitian terapan pada pengelolaan lahan rawa pasang surut, tanah gambut, dan pemuliaan komoditas unggulan Kalimantan.\nPengabdian & Kemitraan Petani|Mentransfer teknologi budidaya ramah lingkungan dan manajemen agribisnis kepada kelompok tani serta pelaku usaha daerah.\nTata Kelola Kampus Lestari|Mewujudkan tata kelola perguruan tinggi yang transparan, akuntabel, dan berwawasan kelestarian ekologi tropis.",
                "Menyelenggarakan pendidikan pertanian yang berkualitas dan berkarakter.\nMengembangkan riset terapan pertanian lahan basah dan berkelanjutan.\nMemberdayakan petani melalui pengabdian dan alih teknologi.\nMengelola kebun percobaan sebagai laboratorium hidup.",
            ],
            'address' => ['Jl. Ahmad Yani Km. 34,5, Loktabat Selatan, Banjarbaru, Kalimantan Selatan 70714', 'Jl. Pertanian No. 1, Banjarbaru, Kalimantan Selatan'],
            'phone' => ['(0511) 477-2890', '(0511) 000-0000'],
            'email' => ['info@ipbl.ac.id', 'info@ipbl.test'],
        ];
        foreach ($settings as $k => [$v, $legacy]) {
            $row = Setting::firstOrNew(['key' => $k]);
            if (! $row->exists || $legacy === null || $row->value === $legacy) {
                $row->fill(['key' => $k, 'value' => $v])->save();
            }
        }

        $this->renameSeeded(StudyProgram::class, [
            'Budidaya Tanaman Pangan' => 'Budidaya Tanaman Perkebunan',
            'Agroteknologi' => 'Agronomi Lahan Basah',
            'Agribisnis' => 'Agribisnis Tropis',
        ]);

        foreach ([
            ['Budidaya Tanaman Perkebunan', 'D3', 'B', 'Ir. Hasan Basri, M.P.', 'Pendidikan vokasi intensif pengelolaan kebun karet, kelapa dalam, dan perkebunan berkelanjutan.||Menitikberatkan pada keterampilan teknis pengelolaan pembibitan, pemeliharaan, penyadapan karet, dan manajemen kebun kelapa dalam serta perkebunan berkelanjutan.', "Semester 1: Dasar Agronomi, Ilmu Tanah, dan Praktik Kebun Percobaan\nSemester 2: Botani Perkebunan, Pemupukan, dan Pengendalian Hama Terpadu\nSemester 3: Pembibitan dan Budidaya Karet, Kelapa Dalam, serta Kopi\nSemester 4: Teknik Penyadapan, Pemanenan, dan Manajemen Kebun Berkelanjutan\nSemester 5: Pengolahan Hasil Perkebunan dan Audit Mutu Agroindustri\nSemester 6: Magang Usaha Tani, Kewirausahaan, dan Tugas Akhir Vokasi", 'prodi_budidaya_tanaman_pangan.jpg', 'Program studi Budidaya Tanaman Pangan membekali mahasiswa dengan kompetensi teori dan praktik lapangan di kebun percobaan.'],
            ['Agronomi Lahan Basah', 'S1', 'Unggul', 'Dr. Siti Aminah, M.P.', 'Kajian pemuliaan tanaman pangan, manajemen tata air rawa pasang surut, dan ekologi tanah gambut.||Mempelajari pemuliaan varietas padi rawa, tata kelola air lahan pasang surut, serta rehabilitasi kesuburan tanah gambut untuk ketahanan pangan daerah.', "Semester 1: Dasar Agronomi, Kimia Tanah, dan Statistik Pertanian\nSemester 2: Ekologi Tanaman, Ilmu Pupuk, dan Praktik Lahan Rawa\nSemester 3: Tata Air Pasang Surut, Pemuliaan Tanaman, dan Perlindungan Tanaman\nSemester 4: Budidaya Padi Rawa, Tanah Gambut, dan Sistem Usaha Tani\nSemester 5: Agronomi Tropis Lestari, Pengelolaan Kesuburan Gambut, dan Metode Riset\nSemester 6: Bioteknologi Tanaman, Pertanian Presisi, dan Kebun Percobaan Terpadu\nSemester 7: Pengabdian kepada Masyarakat dan Seminar Riset Lahan Basah\nSemester 8: Skripsi dan Ujian Komprehensif Agronomi Lahan Basah", 'prodi_agroteknologi.jpg', 'Program studi Agroteknologi membekali mahasiswa dengan kompetensi teori dan praktik lapangan di kebun percobaan.'],
            ['Agribisnis Tropis', 'S1', 'Baik Sekali', 'Dr. Budi Santoso, M.Si.', 'Pengembangan rantai pasok komoditas lokal, koperasi tani digital, dan kewirausahaan pangan.||Menggabungkan manajemen rantai pasok komoditas lokal, pembiayaan pertanian, dan transformasi digital koperasi petani di Kalimantan Selatan.', "Semester 1: Pengantar Agribisnis, Ekonomi Pertanian, dan Akuntansi Dasar\nSemester 2: Manajemen Usaha Tani, Pemasaran Produk Pertanian, dan Statistik Ekonomi\nSemester 3: Rantai Pasok Komoditas Lokal, Pembiayaan Pertanian, dan Hukum Agraria\nSemester 4: Koperasi Tani Digital, Analisis Harga, dan Perdagangan Berkelanjutan\nSemester 5: Agribisnis Perkebunan dan Hortikultura Tropis\nSemester 6: Kewirausahaan Pangan, Logistik Pascapanen, dan Manajemen Risiko\nSemester 7: Studi Kasus Kemitraan Petani dan Proyek Pengembangan Komoditas\nSemester 8: Skripsi dan Ujian Komprehensif Agribisnis Tropis", 'prodi_agribisnis.jpg', 'Program studi Agribisnis membekali mahasiswa dengan kompetensi teori dan praktik lapangan di kebun percobaan.'],
            ['Teknologi Hasil Pertanian', 'S1', 'Baik Sekali', 'Dr. Lina Marlina, M.T.', 'Inovasi pascapanen, pengolahan pangan fungsional, serta standardisasi mutu produk pertanian.||Berfokus pada teknologi pascapanen, rekayasa pangan fungsional berbasis komoditas lokal, dan pengendalian mutu produk agroindustri.', "Semester 1: Kimia Pangan, Mikrobiologi Dasar, dan Dasar Pengolahan Hasil Pertanian\nSemester 2: Teknologi Pascapanen, Gizi Pangan, dan Operasi Unit Pengolahan\nSemester 3: Rekayasa Pangan Fungsional, Pengemasan, dan Sanitasi Higiene Pangan\nSemester 4: Pengolahan Padi dan Serealia, Buah Tropis, serta Produk Perkebunan\nSemester 5: Pengendalian Mutu, Sistem Jaminan Halal, dan Standardisasi Nasional\nSemester 6: Teknologi Fermentasi, Pemanfaatan Limbah Agroindustri, dan Analisis Sensori\nSemester 7: Praktik Industri, Inovasi Produk Lokal, dan Manajemen Usaha Pangan\nSemester 8: Skripsi dan Ujian Komprehensif Teknologi Hasil Pertanian", 'prodi_teknologi_hasil_pertanian.jpg', 'Program studi Teknologi Hasil Pertanian membekali mahasiswa dengan kompetensi teori dan praktik lapangan di kebun percobaan.'],
        ] as [$n, $d, $a, $h, $desc, $curriculum, $img, $legacyDesc]) {
            $program = $this->seedRow(StudyProgram::class, 'name', $n, [
                'degree' => $d,
                'accreditation' => $a,
                'head' => $h,
                'description' => $desc,
                'curriculum' => $curriculum,
            ], ['description' => $legacyDesc]);
            $this->attachSeedImage($program, $img);
        }

        $this->renameSeeded(Facility::class, [
            'Laboratorium Tanah & Tanaman' => 'Laboratorium Agronomi',
            'Rumah Kaca (Greenhouse)' => 'Smart Greenhouse',
            'Kebun Percobaan 12 Hektare' => 'Kebun Percobaan 12 Ha',
            'Perpustakaan Digital' => 'Perpustakaan & Arsip Riset',
        ]);

        foreach ([
            ['Laboratorium Agronomi', 'Analisis kesuburan tanah gambut dan kultur jaringan bibit unggul.||Dilengkapi spektrofotometer serapan tanah gambut, laminar air flow untuk perbanyakan bibit in-vitro, dan ruang uji viabilitas benih.||Gedung Riset Terpadu Lt. 2', 'fasilitas_lab_agronomi.jpg', 'Analisis tanah, nutrisi, dan kesehatan tanaman dengan peralatan modern.'],
            ['Smart Greenhouse', 'Rumah kaca kendali iklim otomatis untuk riset hortikultura presisi.||Rumah kaca dengan sensor kelembapan, suhu, dan irigasi tetes otomatis untuk penelitian budidaya sayuran dan buah tropis bernilai tinggi.||Zona Hortikultura Presisi', 'fasilitas_greenhouse.jpg', 'Fasilitas budidaya terkendali untuk penelitian hortikultura.'],
            ['Kebun Percobaan 12 Ha', 'Petak riset terpadu untuk tanaman pangan, buah tropis, dan perkebunan.||Lahan praktik terbuka dengan tata air mikro rawa pasang surut, petak padi varietas lokal, kebun jeruk Banjar, dan blok agroforestri karet.||Blok A – Blok D · 12 Hektar', 'fasilitas_kebun_percobaan.jpg', 'Lahan praktik terpadu untuk tanaman pangan, hortikultura, dan perkebunan.'],
            ['Perpustakaan & Arsip Riset', 'Koleksi literatur agronomi tropis dan ruang diskusi akademik nyaman.||Menyediakan lebih dari 14.000 koleksi buku agronomi, akses jurnal ilmiah internasional, serta ruang diskusi kolaboratif bagi mahasiswa.||Gedung Rektorat Lt. 1', 'fasilitas_perpustakaan.jpg', 'Akses jurnal pertanian nasional dan internasional.'],
        ] as [$n, $desc, $img, $legacyDesc]) {
            $facility = $this->seedRow(Facility::class, 'name', $n, ['description' => $desc], ['description' => $legacyDesc]);
            $this->attachSeedImage($facility, $img);
        }

        $this->renameSeeded(Commodity::class, [
            'Padi Inpara 9' => 'Padi Siam Unus',
            'Cabai Rawit' => 'Cabai Rawit Hiyung',
        ]);

        foreach ([
            ['Padi Siam Unus', 'Oryza sativa', 'Pangan', 'Petak A-02 · Lahan Rawa Pasang Surut', 'Siap Panen', 5.8, '2026-08-14', '2026-12-24', 'Padi Siam Unus merupakan varietas lokal unggulan Kalimantan Selatan yang beradaptasi tinggi terhadap lahan rawa pasang surut dan tanah sulfat masam. Di kebun percobaan Institut Pertanian Banua Lestari, varietas ini diuji menggunakan pemupukan hayati berbasis mikroba lokal untuk meningkatkan ketahanan rebah dan kualitas beras pera yang diminati masyarakat Banua.', 'komoditas_padi_siam.jpg', 'Padi Inpara 9 (Oryza sativa) dibudidayakan di petak A-01 kebun percobaan sebagai bahan praktik dan penelitian mahasiswa.'],
            ['Jeruk Banjar', 'Citrus reticulata', 'Hortikultura', 'Petak B-05 · Kebun Buah Tropis', 'Masa Tanam', 6.4, '2026-09-10', '2027-03-18', 'Jeruk Banjar dibudidayakan pada petak kebun buah tropis untuk menguji teknik pemupukan organik dan pengendalian hama terpadu pada tanaman buah sitrus lokal Kalimantan Selatan.', 'komoditas_jeruk_banjar.jpg', null],
            ['Nanas Tamban', 'Ananas comosus', 'Hortikultura', 'Petak C-01 · Lahan Gambut Dangkal', 'Siap Panen', 18.5, '2026-06-12', '2026-12-20', 'Nanas Tamban merupakan varietas nanas lokal yang tumbuh baik pada lahan gambut dangkal. Petak C-01 menjadi lokasi uji coba pengaturan tata air dan pemupukan kalium untuk meningkatkan kualitas buah.', 'komoditas_nanas_tamban.jpg', null],
            ['Karet Klon PB 260', 'Hevea brasiliensis', 'Perkebunan', 'Petak D-04 · Blok Agroforestri', 'Penelitian Aktif', 1.8, '2025-01-20', '2030-01-20', 'Karet klon PB 260 diteliti dalam sistem agroforestri bersama tanaman pangan dan buah tropis untuk menilai produktivitas penyadapan serta konservasi kesuburan tanah.', 'komoditas_karet_unggul.jpg', null],
            ['Cabai Rawit Hiyung', 'Capsicum frutescens', 'Hortikultura', 'Petak B-08 · Zona Sayuran Tropis', 'Perawatan', 9.0, '2026-10-05', '2027-01-10', 'Cabai Rawit Hiyung adalah komoditas sayuran unggulan Kalimantan Selatan yang diuji dengan sistem irigasi tetes dan mulsa organik pada zona sayuran tropis.', 'komoditas_cabai_rawit.jpg', 'Cabai Rawit (Capsicum frutescens) dibudidayakan di petak B-01 kebun percobaan sebagai bahan praktik dan penelitian mahasiswa.'],
            ['Kelapa Dalam Banua', 'Cocos nucifera', 'Perkebunan', 'Petak D-01 · Lahan Pesisir Rawa', 'Penelitian Aktif', 3.2, '2025-02-15', '2030-02-15', 'Kelapa Dalam Banua dipelajari untuk pengelolaan lahan pesisir rawa dan pengembangan produk olahan kelapa bersama kelompok tani mitra.', 'komoditas_kelapa_dalam.jpg', null],
        ] as [$n, $l, $c, $p, $s, $y, $plant, $harvest, $desc, $img, $legacyName]) {
            $commodity = $this->seedRow(Commodity::class, 'name', $n, [
                'latin_name' => $l,
                'category' => $c,
                'plot' => $p,
                'status' => $s,
                'yield_per_ha' => $y,
                'planting_date' => $plant,
                'harvest_date' => $harvest,
                'description' => $desc,
                'is_published' => true,
            ], $legacyName ? ['description' => $legacyName] : []);
            $this->attachSeedImage($commodity, $img);
        }

        foreach ([
            ['Jagung Hibrida', 'Zea mays', 'Pangan', 'A-02', 'Siap Panen', 8.5, 'komoditas_jagung_hibrida.jpg'],
            ['Tomat Cherry', 'Solanum lycopersicum', 'Hortikultura', 'B-02', 'Sudah Panen', 25.0, 'komoditas_tomat_cherry.jpg'],
            ['Jahe Merah', 'Zingiber officinale', 'Rempah & Obat', 'D-01', 'Persiapan Lahan', 12.0, 'komoditas_jahe_merah.jpg'],
            ['Kunyit', 'Curcuma longa', 'Rempah & Obat', 'D-02', 'Masa Tanam', 15.0, 'komoditas_kunyit.jpg'],
            ['Kencur', 'Kaempferia galanga', 'Rempah & Obat', 'D-03', 'Sudah Panen', 7.5, 'komoditas_kencur.jpg'],
        ] as [$n, $l, $c, $p, $s, $y, $img]) {
            $commodity = $this->seedRow(Commodity::class, 'name', $n, [
                'latin_name' => $l,
                'category' => $c,
                'plot' => $p,
                'status' => $s,
                'yield_per_ha' => $y,
                'is_published' => true,
                'description' => "$n ($l) dibudidayakan di petak $p kebun percobaan sebagai bahan praktik dan penelitian mahasiswa.",
            ], []);
            $this->attachSeedImage($commodity, $img);
        }

        $this->renameSeeded(Post::class, [
            'Dosen Agroteknologi Raih Hibah Riset Nasional' => 'Tim Riset IPBL Uji Pupuk Hayati pada Lahan Gambut Barito',
            'Panen Raya Padi di Kebun Percobaan' => 'Panen Raya Padi Siam Unus Bersama Petani Mitra',
            'Pendaftaran Mahasiswa Baru Gelombang 2 Dibuka' => 'Jadwal Pendaftaran Mahasiswa Baru Jalur Prestasi 2027',
            'Jadwal UAS Semester Ganjil 2026/2027' => 'Pengumuman Seleksi Asisten Praktikum Kebun Percobaan Semester Genap',
            'Libur Akhir Tahun Akademik' => 'Panggilan Proposal Hibah Penelitian Dosen Muda Banua Lestari',
        ], 'title');

        foreach ([
            ['berita', 'Tim Riset IPBL Uji Pupuk Hayati pada Lahan Gambut Barito', 'Inovasi mikroba lokal mampu meningkatkan serapan hara tanaman pangan hingga 24 persen.', 'Tim peneliti dari Program Studi Agronomi Lahan Basah Institut Pertanian Banua Lestari berhasil menyelesaikan uji coba lapangan formulasi pupuk hayati berbasis konsorsium mikroba lokal di kawasan lahan gambut Kabupaten Barito Kuala.||Penelitian yang berlangsung selama dua musim tanam ini melibatkan delapan mahasiswa tingkat akhir dan kelompok tani mitra. Hasil pengamatan menunjukkan peningkatan serapan nitrogen dan fosfor secara signifikan, sekaligus menekan tingkat keasaman tanah di sekitar perakaran tanaman pangan.||Selanjutnya, formula pupuk hayati ini akan diujicobakan pada Petak A-02 Kebun Percobaan Banjarbaru untuk varietas Padi Siam Unus sebelum didiseminasikan lebih luas kepada petani binaan di Kalimantan Selatan.', '2026-12-18 09:00:00', 'berita_riset_gambut.jpg', 'Riset pengelolaan lahan rawa pasang surut mendapat pendanaan nasional.'],
            ['berita', 'Panen Raya Padi Siam Unus Bersama Petani Mitra', 'Produktivitas petak percobaan A-02 mencapai 5,8 ton per hektar pada musim tanam kedua.', 'Panen raya varietas Padi Siam Unus dilaksanakan di Petak A-02 Kebun Percobaan Banjarbaru bersama kelompok tani mitra.||Kegiatan ini menjadi evaluasi lapangan atas penerapan pemupukan hayati dan pengelolaan tata air rawa pasang surut yang dikembangkan tim agronomi institut.', '2026-12-12 09:00:00', 'berita_panen_raya.jpg', 'Mahasiswa dan dosen memanen padi Inpara 9 pada lahan rawa kebun percobaan.'],
            ['berita', 'Seminar Nasional Agroteknologi Tropis Digelar di Banjarbaru', 'Lebih dari 300 akademisi dan praktisi pertanian membahas strategi adaptasi iklim lahan basah Kalimantan.', 'Seminar Nasional Agroteknologi Tropis digelar di Banjarbaru dengan menghadirkan akademisi, peneliti, dan praktisi pertanian dari berbagai daerah.||Diskusi berfokus pada strategi adaptasi iklim, pengelolaan lahan basah, dan revitalisasi varietas lokal untuk mendukung ketahanan pangan nasional.', '2026-12-05 09:00:00', 'berita_seminar_agrotek.jpg', null],
            ['berita', 'Kunjungan Kelompok Tani ke Kebun Percobaan', 'Petani setempat belajar budidaya cabai dengan sistem irigasi tetes.', 'Kunjungan kelompok tani ke kebun percobaan menjadi ajang pertukaran pengalaman antara dosen, mahasiswa, dan petani mitra.', '2026-12-01 09:00:00', 'berita_kunjungan_tani.jpg', null],
            ['pengumuman', 'Jadwal Pendaftaran Mahasiswa Baru Jalur Prestasi 2027', 'Pendaftaran dibuka mulai 4 Januari hingga 28 Februari 2027 melalui portal admisi resmi kampus.', 'Pendaftaran dibuka mulai 4 Januari hingga 28 Februari 2027 melalui portal admisi resmi kampus.', '2026-12-20 09:00:00', 'pengumuman_pmb.jpg', 'Pendaftaran gelombang 2 dibuka hingga akhir Januari 2027.'],
            ['pengumuman', 'Pengumuman Seleksi Asisten Praktikum Kebun Percobaan Semester Genap', 'Terbuka bagi mahasiswa semester 5 dan 7 Program Studi Agronomi dan Budidaya Tanaman Perkebunan.', 'Terbuka bagi mahasiswa semester 5 dan 7 Program Studi Agronomi dan Budidaya Tanaman Perkebunan.', '2026-12-15 09:00:00', 'pengumuman_uas.jpg', 'UAS dilaksanakan mulai pekan ketiga Januari 2027.'],
            ['pengumuman', 'Panggilan Proposal Hibah Penelitian Dosen Muda Banua Lestari', 'Batas unggah proposal penelitian internal melalui LPPM paling lambat 30 Desember 2026.', 'Batas unggah proposal penelitian internal melalui LPPM paling lambat 30 Desember 2026.', '2026-12-09 09:00:00', 'pengumuman_libur.jpg', 'Kegiatan administrasi libur pada 24 Desember 2026 hingga 1 Januari 2027.'],
            ['pengumuman', 'Kalender Akademik & Batas Pengisian KRS Semester Genap 2026/2027', 'Pengisian KRS semester genap dibuka sesuai kalender akademik yang ditetapkan institut.', 'Pengisian KRS semester genap dibuka sesuai kalender akademik yang ditetapkan institut.', '2026-12-02 09:00:00', 'pengumuman_pmb.jpg', null],
        ] as [$t, $title, $ex, $body, $date, $img, $legacyEx]) {
            $post = $this->seedRow(Post::class, 'title', $title, [
                'type' => $t,
                'excerpt' => $ex,
                'body' => $body,
                'published_at' => $date,
                'user_id' => $admin->id,
            ], $legacyEx ? ['excerpt' => $legacyEx] : []);
            $this->attachSeedImage($post, $img);
        }

        $this->call(StudyProgramCurriculumSeeder::class);
    }

    private function renameSeeded(string $class, array $map, string $column = 'name'): void
    {
        foreach ($map as $from => $to) {
            if ($class::where($column, $to)->exists()) {
                continue;
            }
            $row = $class::where($column, $from)->first();
            if ($row) {
                $row->update([$column => $to, 'slug' => Str::slug($to)]);
            }
        }
    }

    private function seedRow(string $class, string $key, string $value, array $attributes, array $legacy): Model
    {
        $row = $class::firstOrNew([$key => $value]);
        if ($row->exists) {
            foreach ($legacy as $col => $old) {
                if ((string) $row->{$col} !== (string) $old) {
                    return $row;
                }
            }
        }
        $row->fill($attributes)->save();

        return $row;
    }

    /**
     * Foto contoh hanya diperbarui di jalur uploads/seed; unggahan admin tidak pernah ditimpa.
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

        $contents = file_get_contents($source);
        if ($contents === false) {
            return null;
        }

        $target = 'uploads/seed/'.$filename;
        $disk = Storage::disk(config('filesystems.default'));

        if (! $disk->exists($target) || hash('sha256', $disk->get($target)) !== hash('sha256', $contents)) {
            $disk->put($target, $contents);
        }

        return $target;
    }
}
