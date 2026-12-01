<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\PerpusBukuController;
use App\Http\Controllers\PerpusAuthController;

Route::get('/', function () {
    return view('home');
});

Route::get('/salam', function () {
    return "Selamat Pagi! Saya sedang belajar Framework Laravel.";
});

Route::get('/info-kampus', function () {
    return "<h1>Portal Akademik Kampus</h1><p>Selamat datang di sistem informasi terpadu.</p>";
});

Route::get('/mahasiswa/{nama}', function ($nama) {
    return "Halo, ini adalah halaman prodil mahasiswa bernama: <b>" . $nama . "</b>";
});

Route::get('/nilai/{matkul}/{skor}', function ($matkul, $skor) {
    return "Mata Kuliah: <b>" . $matkul . "</b> <br> Nilai Akhir: <b>" . $skor . "</b>";
});

Route::get('/katalog/{kategori?}', function ($kategori = 'Semua Kategori Barang') {
    return "Menampilkan daftar produk untuk kategori: <b>" . $kategori . "</b>";
});

Route::get('/cek-nim/{nim}', function ($nim) {
    return "NIM Mahasiswa valid: " . $nim;
})->where('nim', '[0-9]+');

Route::get('/biodata', function () {
    return view('biodata', [
        'nim'       => '231011403251',
        'nama'      => 'Mohamad Ilham',
        'prodi'     => 'Teknik Informatika',
        'semester'  => 4
    ]);
});

Route::prefix('admin')->group(function () {
    Route::get('/dosen', function () {
        return "Halaman Manajemen Data Dosen (Panel Admin)";
    });

    Route::get('/jadwal', function () {
        return "Halaman Pengaturan Jadwal Kuliah (Panel Admin)";
    });
});

Route::prefix('klinik')->group(function () {
    Route::get('/', function () {
        return view('klinik_utama', [
            'nama_klinik' => 'Klinik Sehat Kampus',
            'jam_operasional' => '08.00 - 16.00 WIB',
            'kepala_klinik' => 'dr. Andi Wijaya, Sp.PD',
        ]);
    });

    Route::get('/layanan', function () {
        return view('klinik_layanan');
    });

    Route::get('/poli/{nama_poli?}', function ($nama_poli = 'Poli Umum (Default)') {
        return 'Anda sedang melihat jadwal dan layanan untuk: ' . e($nama_poli);
    });

    Route::get('/antrean/{nomor}', function ($nomor) {
        return 'Nomor Antrean Anda adalah: ' . e($nomor) . '. Silakan menunggu panggilan di ruang tunggu.';
    })->where('nomor', '[0-9]+');

    Route::get('/kontak', function () {
        return "<!DOCTYPE html>
                <html lang='id'>
                <head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'><title>Kontak Klinik</title></head>
                <body style='font-family: Arial, sans-serif; background: #f3f7f6; padding: 40px; color: #183b35;'>
                    <main style='max-width: 560px; margin: auto; padding: 32px; border-radius: 16px; background: white; box-shadow: 0 8px 24px rgba(24, 59, 53, .08);'>
                        <h1>Kontak Klinik</h1>
                        <p>Telepon ambulans kampus: <a href='tel:0215550123'>(021) 555-0123</a></p>
                        <p>Email klinik: <a href='mailto:klinik@kampus.ac.id'>klinik@kampus.ac.id</a></p>
                        <a href='" . url('/klinik') . "'>Kembali ke Klinik</a>
                    </main>
                </body>
                </html>";
    });
});

Route::prefix('matakuliah')->group(function () {
    Route::get('/', [MataKuliahController::class, 'index']);
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});

Route::prefix('laboratorium')->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index']);
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
});

Route::fallback(function () {
    return "<h2 style='color:red; text-align:center; margin-top:50px; '> 
            Maaf, halaman yang Anda cari tidak ditemukan (404). <br>
            <a href='/'>Kembali ke Halaman Utama</a>
            </h2>";
});

Route::prefix('perpustakaan')->group(function () {
    Route::get('/', function () {
        return view('perpus_beranda', [
            'nama_perpus'   => 'Perpustakaan Digital Universitas',
            'alamat'        => 'Gedung Rektorat Lantai 2'
        ]);
    });

    Route::get('/koleksi', function () {
        return view('perpus_koleksi');
    });

    Route::get('/buku{judul}', function ($judul) {
        $judul_rapi = str_replace('-', ' ', $judul);

        return "<h2>Detail Informasi Buku</h2>
                <p>Judul Buku yang Anda pilih: <b>" . $judul_rapi . "</b></p>
                <p>Status Ketersediaan: <span style='color:green; '>Tersedia di Rak A2</span></p>
                <a href='" . url('/perpustakaan/koleksi') . "'>&laquo; Kembali ke Koleksi Buku</a>";
    });
});

Route::get('/register', [AuthController::class, 'tampilRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);
Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/panel-admin', function () {
        return "<!DOCTYPE html><html lang='id'><head><meta charset='UTF-8'><title>Panel Admin</title></head>
            <body style='font-family:Arial,sans-serif;background:#eff6ff;padding:48px;color:#172554'>
                <main style='max-width:680px;margin:auto;padding:32px;background:white;border-radius:16px'>
                    <h1>Panel Ruang Server Admin</h1><p>Halaman khusus administrator Portal Akademik.</p>
                    <a href='" . url('/dashboard') . "'>Kembali ke Dashboard</a>
                </main>
            </body></html>";
    })->middleware('role:admin');

    Route::get('/krs-mahasiswa', function () {
        return "<!DOCTYPE html><html lang='id'><head><meta charset='UTF-8'><title>Pengisian KRS</title></head>
            <body style='font-family:Arial,sans-serif;background:#f0fdf4;padding:48px;color:#14532d'>
                <main style='max-width:680px;margin:auto;padding:32px;background:white;border-radius:16px'>
                    <h1>Pengisian KRS Mahasiswa</h1><p>Halaman khusus mahasiswa Portal Akademik.</p>
                    <a href='" . url('/dashboard') . "'>Kembali ke Dashboard</a>
                </main>
            </body></html>";
    })->middleware('role:mahasiswa');
});

Route::prefix('perpus')->group(function () {
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);
    Route::get('/login', [PerpusAuthController::class, 'login']);
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);
    Route::post('/logout', [PerpusAuthController::class, 'logout']);
    Route::get('/dashboard', function () {
        return view('perpus_dashboard');
    })->middleware('auth');

    Route::get('/kelola-buku', function () {
        return "<!DOCTYPE html><html lang='id'><head><meta charset='UTF-8'><title>Kelola Buku</title></head>
            <body style='font-family:Arial,sans-serif;background:#eff6ff;padding:48px;color:#172554'>
                <main style='max-width:680px;margin:auto;padding:32px;background:white;border-radius:16px'>
                    <h1>Kelola Buku Perpustakaan</h1><p>Halaman khusus pustakawan E-Perpustakaan Kampus.</p>
                    <a href='" . url('/perpus/dashboard') . "'>Kembali ke Dashboard</a>
                </main>
            </body></html>";
    })->middleware(['auth', 'role:pustakawan']);

    Route::get('/pinjam-buku', function () {
        return "<!DOCTYPE html><html lang='id'><head><meta charset='UTF-8'><title>Pinjam Buku</title></head>
            <body style='font-family:Arial,sans-serif;background:#f0fdf4;padding:48px;color:#14532d'>
                <main style='max-width:680px;margin:auto;padding:32px;background:white;border-radius:16px'>
                    <h1>Pinjam Buku Perpustakaan</h1><p>Halaman khusus anggota E-Perpustakaan Kampus.</p>
                    <a href='" . url('/perpus/dashboard') . "'>Kembali ke Dashboard</a>
                </main>
            </body></html>";
    })->middleware(['auth', 'role:anggota']);
});

Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});

Route::prefix('perpus')->group(function () {
    Route::get('/katalog', [PerpusBukuController::class, 'index']);
    Route::get('/katalog/{kode}', [PerpusBukuController::class, 'detail']);
    Route::post('/pinjam/{kode}', [PerpusBukuController::class, 'pinjam']);
});

Route::get('/client-mahasiswa', function () {
    return view('client_mahasiswa');
});

Route::get('/perpus/katalog-api', function () {
    return view('perpus_katalog_api');
});

Route::get('/kontak', function () {
    return view('kontak');
});

// Praktikum Pemrograman Web II - Mohamad Ilham (07TPLP015)

Route::prefix('lab-keamanan')->group(function () {
    Route::get('/', [\App\Http\Controllers\KeamananController::class, 'index']);
    Route::post('/komentar', [\App\Http\Controllers\KeamananController::class, 'simpanKomentar']);
});

Route::prefix('laporan')->group(function () {
    Route::get('/', [\App\Http\Controllers\LaporanController::class, 'index']);
    Route::get('/pdf', [\App\Http\Controllers\LaporanController::class, 'exportPdf']);
    Route::get('/excel', [\App\Http\Controllers\LaporanController::class, 'exportExcel']);
});

Route::prefix('perpus/laporan')->group(function () {
    Route::get('/', [\App\Http\Controllers\PerpusLaporanController::class, 'index']);
    Route::get('/pdf', [\App\Http\Controllers\PerpusLaporanController::class, 'exportPdf']);
    Route::get('/excel', [\App\Http\Controllers\PerpusLaporanController::class, 'exportExcel']);
});
