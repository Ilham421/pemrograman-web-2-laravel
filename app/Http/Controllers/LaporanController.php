<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    private function ambilDataTransaksi(string $kategori = 'Semua'): array
    {
        $transaksi = [
            [
                'kode' => 'TRX-001',
                'tanggal' => '2026-11-01',
                'keterangan' => 'Iuran Kas Anggota Bulan November',
                'kategori' => 'Pemasukan',
                'nominal' => 1500000,
            ],
            [
                'kode' => 'TRX-002',
                'tanggal' => '2026-11-05',
                'keterangan' => 'Pembelian Spanduk & ATK Workshop Laravel',
                'kategori' => 'Pengeluaran',
                'nominal' => 450000,
            ],
            [
                'kode' => 'TRX-003',
                'tanggal' => '2026-11-10',
                'keterangan' => 'Dana Sponsorship Seminar Nasional IT',
                'kategori' => 'Pemasukan',
                'nominal' => 3000000,
            ],
            [
                'kode' => 'TRX-004',
                'tanggal' => '2026-11-14',
                'keterangan' => 'Konsumsi Pemateri dan Panitia Workshop',
                'kategori' => 'Pengeluaran',
                'nominal' => 850000,
            ],
            [
                'kode' => 'TRX-005',
                'tanggal' => '2026-11-18',
                'keterangan' => 'Sewa Peralatan Sound System & Dokumentasi',
                'kategori' => 'Pengeluaran',
                'nominal' => 600000,
            ],
        ];

        if ($kategori !== 'Semua') {
            $transaksi = array_values(array_filter(
                $transaksi,
                fn (array $item): bool => $item['kategori'] === $kategori,
            ));
        }

        return $transaksi;
    }

    private function hitungRekap(array $transaksi): array
    {
        $totalMasuk = array_sum(array_column(array_filter(
            $transaksi,
            fn (array $item): bool => $item['kategori'] === 'Pemasukan',
        ), 'nominal'));
        $totalKeluar = array_sum(array_column(array_filter(
            $transaksi,
            fn (array $item): bool => $item['kategori'] === 'Pengeluaran',
        ), 'nominal'));

        return [
            'total_masuk' => $totalMasuk,
            'total_keluar' => $totalKeluar,
            'saldo_akhir' => $totalMasuk - $totalKeluar,
        ];
    }

    private function kategoriAktif(Request $request): string
    {
        $kategori = $request->query('kategori', 'Semua');

        return \is_string($kategori) && \in_array($kategori, ['Semua', 'Pemasukan', 'Pengeluaran'], true)
            ? $kategori
            : 'Semua';
    }

    public function index(Request $request)
    {
        $kategori = $this->kategoriAktif($request);
        $transaksi = $this->ambilDataTransaksi($kategori);
        $rekap = $this->hitungRekap($transaksi);

        return view('laporan_index', [
            'transaksi' => $transaksi,
            'kategori_aktif' => $kategori,
            'rekap' => $rekap,
        ]);
    }

    public function exportPdf(Request $request)
    {
        $kategori = $this->kategoriAktif($request);
        $transaksi = $this->ambilDataTransaksi($kategori);
        $rekap = $this->hitungRekap($transaksi);
        $namaFile = 'laporan-kas-'.strtolower($kategori).'.pdf';
        $pdf = Pdf::loadView('laporan_pdf', [
            'transaksi' => $transaksi,
            'kategori_aktif' => $kategori,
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
        $kategori = $this->kategoriAktif($request);
        $transaksi = $this->ambilDataTransaksi($kategori);
        $rekap = $this->hitungRekap($transaksi);
        $namaFile = 'laporan-kas-'.strtolower($kategori).'.csv';

        return response()->streamDownload(function () use ($transaksi, $rekap): void {
            $handle = fopen('php://output', 'wb');
            if ($handle === false) {
                throw new \RuntimeException('Tidak dapat membuka output CSV.');
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['No', 'Kode Transaksi', 'Tanggal', 'Keterangan', 'Kategori', 'Nominal (Rp)'], ';');

            foreach ($transaksi as $index => $item) {
                fputcsv($handle, [
                    $index + 1,
                    $item['kode'],
                    $item['tanggal'],
                    $item['keterangan'],
                    $item['kategori'],
                    $item['nominal'],
                ], ';');
            }

            fwrite($handle, "\r\n");
            fputcsv($handle, ['TOTAL PEMASUKAN', '', '', '', '', $rekap['total_masuk']], ';');
            fputcsv($handle, ['TOTAL PENGELUARAN', '', '', '', '', $rekap['total_keluar']], ';');
            fputcsv($handle, ['SALDO AKHIR', '', '', '', '', $rekap['saldo_akhir']], ';');
            fclose($handle);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
