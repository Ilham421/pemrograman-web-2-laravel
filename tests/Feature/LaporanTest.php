<?php

namespace Tests\Feature;

use App\Models\Buku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_laporan_kas_dapat_diakses(): void
    {
        $this->get('/laporan')
            ->assertOk()
            ->assertSee('Laporan Keuangan Kas Himpunan Mahasiswa')
            ->assertSee('TRX-001')
            ->assertSee('Saldo Akhir Kas');
    }

    public function test_filter_kategori_pengeluaran_diterapkan_pada_laporan(): void
    {
        $this->get('/laporan?kategori=Pengeluaran')
            ->assertOk()
            ->assertSee('TRX-002')
            ->assertDontSee('TRX-001')
            ->assertSee('Total Pengeluaran');
    }

    public function test_preview_pdf_kas_dapat_di_stream(): void
    {
        $this->get('/laporan/pdf?mode=stream')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition');
    }

    public function test_pdf_download_kas_dapat_diunduh(): void
    {
        $this->get('/laporan/pdf?mode=download')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_csv_kas_menggunakan_bom_dan_pemisah_titik_koma(): void
    {
        $response = $this->get('/laporan/excel')
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $content = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);
        $this->assertStringContainsString('"Kode Transaksi";Tanggal', $content);
        $this->assertStringContainsString('SALDO AKHIR', $content);
    }

    public function test_laporan_koleksi_buku_menggunakan_fallback_jika_tabel_kosong(): void
    {
        $this->get('/perpus/laporan')
            ->assertOk()
            ->assertSee('Laporan Koleksi & Stok Buku E-Perpustakaan')
            ->assertSee('Dasar-Dasar Pemrograman')
            ->assertSee('Keamanan Aplikasi Web');
    }

    public function test_filter_status_habis_menampilkan_buku_tanpa_stok(): void
    {
        $this->get('/perpus/laporan?status=Habis')
            ->assertOk()
            ->assertSee('Pemrograman Laravel')
            ->assertSee('Keamanan Aplikasi Web')
            ->assertDontSee('Dasar-Dasar Pemrograman');
    }

    public function test_laporan_buku_memprioritaskan_data_eloquent_jika_tersedia(): void
    {
        Buku::create([
            'kode_buku' => 'BK-DB-001',
            'judul_buku' => 'Judul dari Database',
            'penulis' => 'Penulis Database',
            'stok' => 7,
        ]);

        $this->get('/perpus/laporan')
            ->assertOk()
            ->assertSee('Judul dari Database')
            ->assertDontSee('Dasar-Dasar Pemrograman');
    }

    public function test_csv_laporan_buku_mengandung_bom_dan_rekap(): void
    {
        $response = $this->get('/perpus/laporan/excel')
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $content = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);
        $this->assertStringContainsString('"Kode Buku";"Judul Buku"', $content);
        $this->assertStringContainsString('TOTAL EKSEMPLAR', $content);
    }

    public function test_home_menampilkan_kartu_pertemuan_17(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('PT 17')
            ->assertSee('Laporan Keuangan Kas Himpunan (PDF & Excel)')
            ->assertSee('Laporan Koleksi & Stok Buku E-Perpustakaan')
            ->assertSee(url('/laporan'), false)
            ->assertSee(url('/perpus/laporan'), false);
    }
}
