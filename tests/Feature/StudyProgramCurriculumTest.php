<?php

namespace Tests\Feature;

use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyProgramCurriculumTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function payload(array $o = []): array
    {
        return $o + ['name' => 'Agronomi Lahan Basah', 'degree' => 'S1'];
    }

    public function test_admin_dapat_menyimpan_dan_mengubah_kurikulum_program_studi(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $curriculum = "Semester 1: Dasar Agronomi\nSemester 2: Ilmu Tanah";

        $this->actingAs($admin)->get('/admin/programs/create')->assertOk()->assertSee('Kurikulum');
        $this->actingAs($admin)->post('/admin/programs', $this->payload(['curriculum' => $curriculum]))
            ->assertRedirect('/admin/programs');
        $this->assertDatabaseHas('study_programs', [
            'name' => 'Agronomi Lahan Basah',
            'curriculum' => $curriculum,
        ]);

        $program = StudyProgram::firstWhere('name', 'Agronomi Lahan Basah');
        $this->actingAs($admin)->get('/admin/programs/'.$program->id.'/edit')->assertOk()->assertSee('Kurikulum');
        $this->actingAs($admin)->put('/admin/programs/'.$program->id, $this->payload([
            'curriculum' => 'Semester 1: Pembaruan Kurikulum',
        ]))->assertRedirect('/admin/programs');
        $this->assertDatabaseHas('study_programs', [
            'id' => $program->id,
            'curriculum' => 'Semester 1: Pembaruan Kurikulum',
        ]);
    }

    public function test_editor_ditolak_403_pada_manajemen_kurikulum(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $program = StudyProgram::create(['name' => 'Agribisnis Tropis', 'degree' => 'S1']);

        $this->actingAs($editor)->get('/admin/programs/create')->assertForbidden();
        $this->actingAs($editor)->post('/admin/programs', $this->payload(['name' => 'Program Baru']))
            ->assertForbidden();
        $this->actingAs($editor)->get('/admin/programs/'.$program->id.'/edit')->assertForbidden();
        $this->actingAs($editor)->put('/admin/programs/'.$program->id, $this->payload([
            'curriculum' => 'Semester 1: Tidak Diizinkan',
        ]))->assertForbidden();
        $this->assertDatabaseMissing('study_programs', ['name' => 'Program Baru']);
        $this->assertDatabaseMissing('study_programs', ['curriculum' => 'Semester 1: Tidak Diizinkan']);
    }

    public function test_validasi_kurikulum_menolak_lebih_dari_5000_karakter(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post('/admin/programs', $this->payload([
            'curriculum' => str_repeat('a', 5001),
        ]))->assertSessionHasErrors('curriculum');
        $this->assertDatabaseCount('study_programs', 0);

        $this->actingAs($admin)->post('/admin/programs', $this->payload([
            'name' => 'Program Batas',
            'curriculum' => str_repeat('a', 5000),
        ]))->assertRedirect('/admin/programs');
        $this->assertDatabaseHas('study_programs', ['name' => 'Program Batas']);
    }

    public function test_halaman_publik_menampilkan_tombol_kurikulum_hanya_jika_terisi(): void
    {
        $filled = StudyProgram::create([
            'name' => 'Agronomi Lahan Basah',
            'degree' => 'S1',
            'curriculum' => "Semester 1: Dasar Agronomi <script>alert(1)</script>\nSemester 2: Ilmu Tanah",
        ]);
        $empty = StudyProgram::create(['name' => 'Agribisnis Tropis', 'degree' => 'S1']);

        $html = $this->get('/program-studi')->assertOk()->getContent();

        $this->assertStringContainsString('id="prodi-'.$filled->slug.'"', $html);
        $this->assertStringContainsString('id="prodi-'.$empty->slug.'"', $html);
        $this->assertSame(1, substr_count($html, 'id="kurikulum-'.$filled->slug.'"'));
        preg_match('/<article id="prodi-'.$empty->slug.'".*?<\/article>/s', $html, $emptyCard);
        preg_match('/<article id="prodi-'.$filled->slug.'".*?<\/article>/s', $html, $filledCard);
        $this->assertStringNotContainsString('Lihat Kurikulum', $emptyCard[0] ?? '');
        $this->assertStringNotContainsString('@click="open = !open"', $emptyCard[0] ?? '');
        $this->assertStringContainsString('Lihat Kurikulum →', $filledCard[0] ?? '');
        $this->assertSame(1, substr_count($filledCard[0] ?? '', '@click="open = !open"'));
        $this->assertStringContainsString('x-html="curriculum"', $html);
        $this->assertStringContainsString('Semester 1: Dasar Agronomi', $html);
        $this->assertStringContainsString('Semester 2: Ilmu Tanah', $html);
        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $this->assertStringContainsString('\\u003Cbr \\/\\u003E', $html);
        $this->assertStringContainsString('\\u0026lt;script\\u0026gt;', $html);
    }
}
