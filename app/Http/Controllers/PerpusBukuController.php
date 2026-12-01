<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PerpusBukuController extends Controller
{
    private array $buku = [
        'BK-001' => [
            'judul' => 'Dasar-Dasar Pemrograman',
            'penulis' => 'Rizal Hadi',
            'stok' => 4,
        ],
        'BK-002' => [
            'judul' => 'Sistem Basis Data',
            'penulis' => 'Maya Putri',
            'stok' => 2,
        ],
        'BK-003' => [
            'judul' => 'Pemrograman Laravel',
            'penulis' => 'Andi Wijaya',
            'stok' => 0,
        ],
    ];

    public function index()
    {
        return view('perpus_katalog', ['buku' => $this->buku]);
    }

    public function detail(string $kode)
    {
        if (!isset($this->buku[$kode])) {
            abort(404, "Kode buku {$kode} tidak ditemukan di katalog perpustakaan.");
        }

        $buku = $this->buku[$kode];

        if (request()->query('debug') == '1') {
            dd([
                'INFO_DEBUG' => 'Memeriksa data buku sebelum simulasi peminjaman',
                'kode' => $kode,
                'buku' => $buku,
            ]);
        }

        try {
            if ($buku['stok'] <= 0) {
                throw new \Exception('Stok buku sedang habis. Silakan pilih buku lain.');
            }

            return view('perpus_buku_detail', [
                'kode' => $kode,
                'buku' => $buku,
                'pesan_error' => null,
                'hasil_peminjaman' => null,
            ]);
        } catch (\Throwable $e) {
            Log::error("Error pengecekan buku {$kode}: " . $e->getMessage());

            return view('perpus_buku_detail', [
                'kode' => $kode,
                'buku' => $buku,
                'pesan_error' => $e->getMessage(),
                'hasil_peminjaman' => null,
            ]);
        }
    }

    public function pinjam(Request $request, string $kode)
    {
        if (!isset($this->buku[$kode])) {
            abort(404, "Kode buku {$kode} tidak ditemukan di katalog perpustakaan.");
        }

        $buku = $this->buku[$kode];

        if ($request->query('debug') == '1') {
            dd([
                'INFO_DEBUG' => 'Data buku dan input simulasi peminjaman',
                'kode' => $kode,
                'buku' => $buku,
                'hari' => $request->input('hari'),
            ]);
        }

        try {
            if ($buku['stok'] <= 0) {
                throw new \Exception('Stok buku sedang habis. Silakan pilih buku lain.');
            }

            $hariInput = $request->input('hari', 7);
            $hari = filter_var($hariInput, FILTER_VALIDATE_INT);

            if ($hari === false || $hari <= 0 || $hari > 3650) {
                throw new \Exception('Lama peminjaman harus berupa bilangan bulat antara 1 dan 3650 hari.');
            }

            $hariTerlambat = max(0, $hari - 7);
            $denda = $hariTerlambat * 1000;
            $hasilPeminjaman = [
                'hari' => $hari,
                'hari_terlambat' => $hariTerlambat,
                'denda' => $denda,
            ];

            Log::info("Simulasi peminjaman buku {$kode} berhasil.", $hasilPeminjaman);

            return view('perpus_buku_detail', [
                'kode' => $kode,
                'buku' => $buku,
                'pesan_error' => null,
                'hasil_peminjaman' => $hasilPeminjaman,
            ]);
        } catch (\Throwable $e) {
            Log::error("Error simulasi peminjaman buku {$kode}: " . $e->getMessage());

            return view('perpus_buku_detail', [
                'kode' => $kode,
                'buku' => $buku,
                'pesan_error' => $e->getMessage(),
                'hasil_peminjaman' => null,
            ]);
        }
    }
}
