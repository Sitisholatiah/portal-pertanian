<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramCurriculumSeeder extends Seeder
{
    private const CURRICULA = [
        'agribisnis-tropis' => "Semester 1: Pengantar Agribisnis, Ekonomi Pertanian, dan Akuntansi Dasar\nSemester 2: Manajemen Usaha Tani, Pemasaran Produk Pertanian, dan Statistik Ekonomi\nSemester 3: Rantai Pasok Komoditas Lokal, Pembiayaan Pertanian, dan Hukum Agraria\nSemester 4: Koperasi Tani Digital, Analisis Harga, dan Perdagangan Berkelanjutan\nSemester 5: Agribisnis Perkebunan dan Hortikultura Tropis\nSemester 6: Kewirausahaan Pangan, Logistik Pascapanen, dan Manajemen Risiko\nSemester 7: Studi Kasus Kemitraan Petani dan Proyek Pengembangan Komoditas\nSemester 8: Skripsi dan Ujian Komprehensif Agribisnis Tropis",
        'agronomi-lahan-basah' => "Semester 1: Dasar Agronomi, Kimia Tanah, dan Statistik Pertanian\nSemester 2: Ekologi Tanaman, Ilmu Pupuk, dan Praktik Lahan Rawa\nSemester 3: Tata Air Pasang Surut, Pemuliaan Tanaman, dan Perlindungan Tanaman\nSemester 4: Budidaya Padi Rawa, Tanah Gambut, dan Sistem Usaha Tani\nSemester 5: Agronomi Tropis Lestari, Pengelolaan Kesuburan Gambut, dan Metode Riset\nSemester 6: Bioteknologi Tanaman, Pertanian Presisi, dan Kebun Percobaan Terpadu\nSemester 7: Pengabdian kepada Masyarakat dan Seminar Riset Lahan Basah\nSemester 8: Skripsi dan Ujian Komprehensif Agronomi Lahan Basah",
        'budidaya-tanaman-perkebunan' => "Semester 1: Dasar Agronomi, Ilmu Tanah, dan Praktik Kebun Percobaan\nSemester 2: Botani Perkebunan, Pemupukan, dan Pengendalian Hama Terpadu\nSemester 3: Pembibitan dan Budidaya Karet, Kelapa Dalam, serta Kopi\nSemester 4: Teknik Penyadapan, Pemanenan, dan Manajemen Kebun Berkelanjutan\nSemester 5: Pengolahan Hasil Perkebunan dan Audit Mutu Agroindustri\nSemester 6: Magang Usaha Tani, Kewirausahaan, dan Tugas Akhir Vokasi",
        'teknologi-hasil-pertanian' => "Semester 1: Kimia Pangan, Mikrobiologi Dasar, dan Dasar Pengolahan Hasil Pertanian\nSemester 2: Teknologi Pascapanen, Gizi Pangan, dan Operasi Unit Pengolahan\nSemester 3: Rekayasa Pangan Fungsional, Pengemasan, dan Sanitasi Higiene Pangan\nSemester 4: Pengolahan Padi dan Serealia, Buah Tropis, serta Produk Perkebunan\nSemester 5: Pengendalian Mutu, Sistem Jaminan Halal, dan Standardisasi Nasional\nSemester 6: Teknologi Fermentasi, Pemanfaatan Limbah Agroindustri, dan Analisis Sensori\nSemester 7: Praktik Industri, Inovasi Produk Lokal, dan Manajemen Usaha Pangan\nSemester 8: Skripsi dan Ujian Komprehensif Teknologi Hasil Pertanian",
    ];

    public function run(): void
    {
        foreach (self::CURRICULA as $slug => $curriculum) {
            StudyProgram::where('slug', $slug)->update(['curriculum' => $curriculum]);
        }
    }
}
