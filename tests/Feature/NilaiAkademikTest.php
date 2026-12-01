<?php

namespace Tests\Feature;

use Tests\TestCase;

class NilaiAkademikTest extends TestCase
{
    public function test_halaman_utama_uji_nilai_dapat_diakses(): void
    {
        $this->get('/uji-nilai')
            ->assertStatus(200)
            ->assertSee('Panel Simulasi Error Handling & Debugging')
            ->assertSee('Rizky Pratama');
    }

    public function test_perhitungan_ip_mahasiswa_normal_akurat(): void
    {
        $this->get('/uji-nilai/hitung/2410114001')
            ->assertStatus(200)
            ->assertSee('3.80')
            ->assertSee('24 SKS');
    }

    public function test_error_handling_saat_total_sks_bernilai_nol(): void
    {
        $this->get('/uji-nilai/hitung/2410114003')
            ->assertStatus(200)
            ->assertSee('Total SKS bernilai 0');
    }

    public function test_nim_tidak_terdaftar_menampilkan_error_404(): void
    {
        $this->get('/uji-nilai/hitung/99999999')
            ->assertStatus(404);
    }
}
