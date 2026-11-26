<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Layanan;
use App\Models\Portfolio;
use App\Models\Kontak;
use App\Models\User;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_render_successfully(): void
    {
        Layanan::create([
            'judul' => 'Desain Arsitektur',
            'deskripsi' => 'Perencanaan desain arsitektur lengkap.',
            'fitur_1' => 'Gambar 3D',
            'fitur_2' => 'RAB Detail',
            'fitur_3' => 'DED Lengkap',
            'icon_color' => 'var(--primary)',
        ]);

        Portfolio::create([
            'nama_proyek' => 'Rumah Pakis',
            'kategori' => 'Residensial',
            'judul' => 'Rumah Tropis 2 Lantai',
            'deskripsi' => 'Konstruksi rumah tinggal.',
            'luas' => '200 m²',
            'tahun' => '2024',
        ]);

        $routes = ['/', '/tentang', '/layanan', '/portofolio', '/kontak', '/kontak/terima-kasih', '/admin/login'];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
        }
    }

    public function test_contact_form_submission_stores_message_and_redirects(): void
    {
        $payload = [
            'nama' => 'Ahmad Fauzi',
            'email' => 'ahmad@example.com',
            'telepon' => '085712345678',
            'jenis_proyek' => 'Desain Arsitektur Baru',
            'pesan' => 'Saya ingin merancang rumah 2 lantai di Surabaya Barat.',
        ];

        $response = $this->post('/kontak', $payload);

        $response->assertRedirect(route('kontak.terima-kasih'));
        $this->assertDatabaseHas('kontaks', [
            'email' => 'ahmad@example.com',
            'nama' => 'Ahmad Fauzi',
        ]);
    }

    public function test_admin_dashboard_requires_authentication(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/admin/login');
    }

    public function test_authenticated_admin_can_access_dashboard(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('Ringkasan Dashboard');
    }

    public function test_admin_can_export_contacts_to_csv(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        Kontak::create([
            'nama' => 'Test Klien',
            'email' => 'klien@example.com',
            'telepon' => '08123456789',
            'jenis_proyek' => 'Rumah',
            'pesan' => 'RAB rumah',
            'status' => 'baru',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.kontak.export'));
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}
