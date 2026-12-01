<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PerpusLaporanController extends Controller
{
    private function ambilDataBuku(): array
    {
        if (Schema::hasTable('bukus')) {
            $buku = [];
            foreach (Buku::query()->orderBy('id')->get() as $item) {
                $buku[] = $item->only([
                    'kode_buku',
                    'judul_buku',
                    'penulis',
                    'stok',
                ]);
            }

            if ($buku !== []) {
                return $buku;
            }
        }

        return [
            ['kode_buku' => 'BK-001', 'judul_buku' => 'Dasar-Dasar Pemrograman', 'penulis' => 'Rizal Hadi', 'stok' => 4],
            ['kode_buku' => 'BK-002', 'judul_buku' => 'Sistem Basis Data', 'penulis' => 'Maya Putri', 'stok' => 2],
            ['kode_buku' => 'BK-003', 'judul_buku' => 'Pemrograman Laravel', 'penulis' => 'Andi Wijaya', 'stok' => 0],
            ['kode_buku' => 'BK-004', 'judul_buku' => 'Jaringan Komputer', 'penulis' => 'Siti Aminah', 'stok' => 3],
            ['kode_buku' => 'BK-005', 'judul_buku' => 'Keamanan Aplikasi Web', 'penulis' => 'Budi Santoso', 'stok' => 0],
        ];
    }

    private function statusAktif(Request $request): string
    {
        $status = $request->query('status', 'Semua');

        return \is_string($status) && \in_array($status, ['Semua', 'Tersedia', 'Habis'], true)
            ? $status
            : 'Semua';
    }

    private function siapkanLaporan(Request $request): array
    {
        $status = $this->statusAktif($request);
        $buku = $this->ambilDataBuku();

        if ($status === 'Tersedia') {
            $buku = array_values(array_filter($buku, fn (array $item): bool => (int) $item['stok'] > 0));
        } elseif ($status === 'Habis') {
            $buku = array_values(array_filter($buku, fn (array $item): bool => (int) $item['stok'] === 0));
        }

        $rekap = [
            'total_judul' => \count($buku),
            'total_eksemplar' => array_sum(array_column($buku, 'stok')),
            'jumlah_habis' => \count(array_filter(
                $buku,
                fn (array $item): bool => (int) $item['stok'] === 0,
            )),
        ];

        return [$buku, $status, $rekap];
    }

    public function index(Request $request)
    {
        [$buku, $status, $rekap] = $this->siapkanLaporan($request);

        return view('perpus_laporan_index', [
            'buku' => $buku,
            'status_aktif' => $status,
            'rekap' => $rekap,
        ]);
    }

    public function exportPdf(Request $request)
    {
        [$buku, $status, $rekap] = $this->siapkanLaporan($request);
        $namaFile = 'laporan-koleksi-buku-'.strtolower($status).'.pdf';
        $pdf = Pdf::loadView('perpus_laporan_pdf', [
            'buku' => $buku,
            'status_aktif' => $status,
            'rekap' => $rekap,
            'tanggal_cetak' => date('d F Y'),
        ])->setPaper('a4', 'portrait');

        if ($request->query('mode', 'download') === 'stream') {
            return $pdf->stream($namaFile);
        }

        return $pdf->download($namaFile);
    }

    public function exportExcel(Request $request)
    {
        [$buku, $status, $rekap] = $this->siapkanLaporan($request);
        $namaFile = 'laporan-koleksi-buku-'.strtolower($status).'.csv';

        return response()->streamDownload(function () use ($buku, $rekap): void {
            $handle = fopen('php://output', 'wb');
            if ($handle === false) {
                throw new \RuntimeException('Tidak dapat membuka output CSV.');
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['No', 'Kode Buku', 'Judul Buku', 'Penulis', 'Stok'], ';');

            foreach ($buku as $index => $item) {
                fputcsv($handle, [
                    $index + 1,
                    $item['kode_buku'],
                    $item['judul_buku'],
                    $item['penulis'],
                    $item['stok'],
                ], ';');
            }

            fwrite($handle, "\r\n");
            fputcsv($handle, ['TOTAL JUDUL', $rekap['total_judul']], ';');
            fputcsv($handle, ['TOTAL EKSEMPLAR', $rekap['total_eksemplar']], ';');
            fputcsv($handle, ['JUMLAH STOK HABIS', $rekap['jumlah_habis']], ';');
            fclose($handle);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
