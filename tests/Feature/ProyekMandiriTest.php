<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProyekMandiriTest extends TestCase
{
    public function test_katalog_perpustakaan_menampilkan_data_buku(): void
    {
        $this->get('/perpus/katalog')
            ->assertStatus(200)
            ->assertSee('Katalog Buku E-Perpustakaan Kampus')
            ->assertSee('Dasar-Dasar Pemrograman')
            ->assertSee('BK-003');
    }

    public function test_stok_habis_ditangani_dengan_pesan_peringatan(): void
    {
        $this->post('/perpus/pinjam/BK-003', ['hari' => 7])
            ->assertStatus(200)
            ->assertSee('Peminjaman tidak dapat diproses')
            ->assertSee('Stok buku sedang habis');
    }

    public function test_detail_buku_stok_habis_menampilkan_peringatan_dan_tidak_menyediakan_form_pinjam(): void
    {
        $this->get('/perpus/katalog/BK-003')
            ->assertStatus(200)
            ->assertSee('Stok buku sedang habis')
            ->assertSee('Peminjaman tidak tersedia')
            ->assertDontSee('Simulasikan Peminjaman');
    }

    public function test_katalog_menyediakan_tombol_debug_dan_tautan_uji_404(): void
    {
        $this->get('/perpus/katalog')
            ->assertStatus(200)
            ->assertSee('/perpus/katalog/BK-001?debug=1')
            ->assertSee('/perpus/katalog/BK-999');
    }

    public function test_lama_peminjaman_tidak_wajar_ditangani_dengan_pesan_peringatan(): void
    {
        $this->post('/perpus/pinjam/BK-001', ['hari' => 0])
            ->assertStatus(200)
            ->assertSee('Lama peminjaman harus berupa bilangan bulat');
    }

    public function test_kode_buku_tidak_ditemukan_mengembalikan_404(): void
    {
        $this->get('/perpus/katalog/BK-999')
            ->assertStatus(404)
            ->assertSee('Kode buku BK-999 tidak ditemukan di katalog perpustakaan.');
    }

    public function test_peminjaman_normal_menampilkan_simulasi_denda(): void
    {
        $this->post('/perpus/pinjam/BK-001', ['hari' => 10])
            ->assertStatus(200)
            ->assertSee('Simulasi peminjaman 10 hari berhasil.')
            ->assertSee('Rp 3.000');
    }
}
