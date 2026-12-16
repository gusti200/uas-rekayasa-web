<?php

namespace Tests\Feature;

use App\Models\Tanaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TanamanTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create(['name' => 'Admin', 'username' => 'admin', 'password' => 'admin123']);
    }

    private function dataValid(array $ubah = []): array
    {
        return array_merge([
            'nama_tanaman' => 'Cabai Rawit', 'jenis' => 'Sayuran buah', 'umur' => 4,
            'lokasi_penanaman' => 'Bedeng A', 'jenis_perawatan' => 'Disiram tiap hari',
        ], $ubah);
    }

    public function test_halaman_publik_bisa_dibuka_tanpa_login(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_halaman_admin_butuh_login(): void
    {
        $this->get('/admin/tanaman')->assertRedirect('/login');
    }

    public function test_login_berhasil_dan_gagal(): void
    {
        $this->admin();
        $this->post('/login', ['username' => 'admin', 'password' => 'salah'])->assertSessionHasErrors('username');
        $this->post('/login', ['username' => 'admin', 'password' => 'admin123'])->assertRedirect('/admin/tanaman');
    }

    public function test_tambah_data_berhasil(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin())
            ->post('/admin/tanaman', $this->dataValid(['gambar' => UploadedFile::fake()->image('a.jpg')]))
            ->assertRedirect('/admin/tanaman');
        $this->assertDatabaseHas('tanaman', ['nama_tanaman' => 'Cabai Rawit']);
    }

    public function test_validasi_error_jika_nama_kosong(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/tanaman', $this->dataValid(['nama_tanaman' => '']))
            ->assertSessionHasErrors('nama_tanaman');
    }

    public function test_ubah_dan_hapus_data(): void
    {
        $t = Tanaman::create($this->dataValid());
        $admin = $this->admin();

        $this->actingAs($admin)->put("/admin/tanaman/{$t->id}", $this->dataValid(['nama_tanaman' => 'Cabai Merah']))
            ->assertRedirect('/admin/tanaman');
        $this->assertDatabaseHas('tanaman', ['nama_tanaman' => 'Cabai Merah']);

        $this->actingAs($admin)->delete("/admin/tanaman/{$t->id}")->assertRedirect('/admin/tanaman');
        $this->assertDatabaseMissing('tanaman', ['id' => $t->id]);
    }

    public function test_export_pdf(): void
    {
        Tanaman::create($this->dataValid());
        $this->actingAs($this->admin())->get('/admin/tanaman/export-pdf')->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
