<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Mahasiswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RestfulApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_api_supports_crud_and_validation(): void
    {
        $this->getJson('/api/mahasiswa')
            ->assertOk()
            ->assertJsonPath('jumlah_data', 0);

        $this->postJson('/api/mahasiswa', [
            'nim' => '231011400001',
            'nama' => 'Alya Putri',
            'jurusan' => 'Teknik Informatika',
            'ipk' => 3.75,
        ])->assertCreated()
            ->assertJsonPath('status', true);

        $this->postJson('/api/mahasiswa', [
            'nim' => '231011400001',
            'nama' => 'Nama Duplikat',
            'jurusan' => 'Teknik Informatika',
            'ipk' => 3.5,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['nim']);

        $mahasiswa = Mahasiswa::firstOrFail();
        $id = (string) $mahasiswa->getKey();

        $this->getJson('/api/mahasiswa/'.$id)
            ->assertOk()
            ->assertJsonPath('data.nim', '231011400001');

        $this->putJson('/api/mahasiswa/'.$id, [
            'nim' => '231011400001',
            'nama' => 'Alya Putri Updated',
            'jurusan' => 'Sistem Informasi',
            'ipk' => 3.8,
        ])->assertOk()
            ->assertJsonPath('data.nama', 'Alya Putri Updated');

        $this->deleteJson('/api/mahasiswa/'.$id)
            ->assertOk();

        $this->getJson('/api/mahasiswa/'.$id)
            ->assertNotFound()
            ->assertJsonPath('status', false);
    }

    public function test_buku_api_supports_crud_and_validation(): void
    {
        $this->postJson('/api/buku', [
            'kode_buku' => 'BK-API-001',
            'judul_buku' => 'Belajar Laravel',
            'penulis' => 'A. Penulis',
            'stok' => 5,
        ])->assertCreated()
            ->assertJsonPath('data.stok', 5);

        $this->postJson('/api/buku', [
            'kode_buku' => 'BK-API-002',
            'judul_buku' => 'Stok Tidak Valid',
            'penulis' => 'A. Penulis',
            'stok' => -1,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['stok']);

        $buku = Buku::firstOrFail();
        $id = (string) $buku->getKey();

        $this->getJson('/api/buku/'.$id)
            ->assertOk()
            ->assertJsonPath('data.kode_buku', 'BK-API-001');

        $this->putJson('/api/buku/'.$id, [
            'kode_buku' => 'BK-API-001',
            'judul_buku' => 'Laravel Lanjutan',
            'penulis' => 'A. Penulis',
            'stok' => 8,
        ])->assertOk()
            ->assertJsonPath('data.stok', 8);

        $this->deleteJson('/api/buku/'.$id)
            ->assertOk();

        $this->getJson('/api/buku/'.$id)
            ->assertNotFound()
            ->assertJsonPath('status', false);
    }

    public function test_api_consumer_pages_are_available(): void
    {
        $this->get('/client-mahasiswa')->assertOk();
        $this->get('/perpus/katalog-api')->assertOk();
    }
}
