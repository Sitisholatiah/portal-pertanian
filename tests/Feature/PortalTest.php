<?php

namespace Tests\Feature;

use App\Models\Commodity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function commodity(array $o = []): Commodity
    {
        return Commodity::create($o + ['name' => 'Padi', 'category' => 'Pangan', 'status' => 'Masa Tanam', 'is_published' => true]);
    }

    private function payload(array $o = []): array
    {
        return $o + ['name' => 'Cabai Rawit', 'category' => 'Hortikultura', 'status' => 'Masa Tanam', 'is_published' => 1];
    }

    public function test_halaman_beranda_dapat_dibuka(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_katalog_komoditas_publik_menampilkan_dan_memfilter(): void
    {
        $this->commodity(['name' => 'Padi Inpara', 'category' => 'Pangan']);
        $this->commodity(['name' => 'Jahe Merah', 'category' => 'Rempah & Obat']);

        $this->get('/komoditas')->assertOk()->assertSee('Padi Inpara')->assertSee('Jahe Merah');
        $this->get('/komoditas?category=Pangan')->assertSee('Padi Inpara')->assertDontSee('Jahe Merah');
        $this->get('/komoditas?q=jahe')->assertSee('Jahe Merah')->assertDontSee('Padi Inpara');
    }

    public function test_slug_komoditas_unik(): void
    {
        $a = $this->commodity(['name' => 'Kunyit']);
        $b = $this->commodity(['name' => 'Kunyit']);
        $this->assertNotEquals($a->slug, $b->slug);
        $this->get('/komoditas/'.$b->slug)->assertOk();
    }

    public function test_tamu_diarahkan_ke_login_saat_membuka_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_editor_ditolak_403_pada_manajemen_pengguna(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/programs')->assertForbidden();
    }

    public function test_editor_boleh_mengelola_komoditas(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $this->actingAs($editor)->get('/admin/commodities')->assertOk();
        $this->actingAs($editor)->post('/admin/commodities', $this->payload())->assertRedirect('/admin/commodities');
        $this->assertDatabaseHas('commodities', ['name' => 'Cabai Rawit', 'slug' => 'cabai-rawit']);
    }

    public function test_admin_dapat_membuka_manajemen_pengguna(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/admin/users')->assertOk();
    }

    public function test_validasi_server_menolak_data_tidak_valid(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->post('/admin/commodities', ['name' => '', 'category' => 'Salah', 'status' => ''])
            ->assertSessionHasErrors(['name', 'category', 'status']);
        $this->assertDatabaseCount('commodities', 0);
    }

    public function test_admin_dan_editor_dapat_mengubah_dan_menghapus_komoditas_lewat_id(): void
    {
        foreach (['admin', 'editor'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $commodity = $this->commodity(['name' => 'Padi '.$role]);

            $this->actingAs($user)->get('/admin/commodities/'.$commodity->id.'/edit')
                ->assertOk()->assertSee('Padi '.$role);
            $this->actingAs($user)->put('/admin/commodities/'.$commodity->id, $this->payload(['name' => 'Cabai '.$role]))
                ->assertRedirect('/admin/commodities');
            $this->assertDatabaseHas('commodities', ['id' => $commodity->id, 'name' => 'Cabai '.$role]);

            $this->actingAs($user)->delete('/admin/commodities/'.$commodity->id)
                ->assertRedirect('/admin/commodities');
            $this->assertDatabaseMissing('commodities', ['id' => $commodity->id]);
        }
    }

    public function test_detail_komoditas_publik_terbuka_lewat_slug(): void
    {
        $commodity = $this->commodity(['name' => 'Padi Inpara']);

        $this->get('/komoditas/'.$commodity->slug)->assertOk()->assertSee('Padi Inpara');
        $this->get('/komoditas')->assertSee('/komoditas/'.$commodity->slug);
        $this->get('/')->assertSee('/komoditas/'.$commodity->slug);
    }

    public function test_login_berhasil_dan_gagal(): void
    {
        $u = User::factory()->create(['role' => 'admin', 'password' => 'rahasia123']);
        $this->post('/login', ['email' => $u->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => $u->email, 'password' => 'rahasia123'])->assertRedirect('/admin');
    }
}
