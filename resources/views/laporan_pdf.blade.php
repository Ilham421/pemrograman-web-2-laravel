<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Kas Himpunan</title>
    <style>
        @page { margin: 32px 38px; }
        body { color: #172033; font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; }
        .letterhead { padding-bottom: 12px; border-bottom: 3px double #1e3a8a; text-align: center; }
        .letterhead h1 { margin: 0 0 5px; color: #1e3a8a; font-size: 16px; }
        .letterhead p { margin: 2px 0; }
        h2 { margin: 18px 0 12px; font-size: 14px; text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        .meta { margin: 16px 0; }
        .meta td { padding: 4px 6px; border: 0; }
        .data th, .data td { padding: 7px 6px; border: 1px solid #94a3b8; }
        .data th { background: #eaf1ff; text-align: left; }
        .right { text-align: right; }
        .total td { font-weight: bold; background: #f1f5f9; }
        .balance td { color: #1e3a8a; font-weight: bold; }
        .signature { width: 100%; margin-top: 35px; text-align: center; }
        .signature td { width: 50%; padding: 4px 20px; border: 0; }
        .sign-space { height: 58px; }
    </style>
</head>
<body>
    <header class="letterhead">
        <h1>HIMPUNAN MAHASISWA TEKNIK INFORMATIKA</h1>
        <p>Fakultas Ilmu Komputer • Universitas</p>
        <p>Laporan pertanggungjawaban kas kegiatan kemahasiswaan</p>
    </header>

    <h2>LAPORAN KEUANGAN KAS HIMPUNAN MAHASISWA</h2>

    <table class="meta">
        <tr><td><strong>Filter Kategori</strong></td><td>: {{ $kategori_aktif }}</td></tr>
        <tr><td><strong>Tanggal Cetak</strong></td><td>: {{ $tanggal_cetak }}</td></tr>
        <tr><td><strong>Jumlah Data</strong></td><td>: {{ count($transaksi) }} transaksi</td></tr>
        <tr><td><strong>Status Dokumen</strong></td><td>: Dokumen laporan resmi</td></tr>
    </table>

    <table class="data">
        <thead>
            <tr><th>No</th><th>Kode</th><th>Tanggal</th><th>Keterangan</th><th>Kategori</th><th class="right">Nominal (Rp)</th></tr>
        </thead>
        <tbody>
            @foreach ($transaksi as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item['kode'] }}</td>
                    <td>{{ $item['tanggal'] }}</td>
                    <td>{{ $item['keterangan'] }}</td>
                    <td>{{ $item['kategori'] }}</td>
                    <td class="right">{{ number_format($item['nominal'], 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="total"><td colspan="5">TOTAL PEMASUKAN</td><td class="right">{{ number_format($rekap['total_masuk'], 0, ',', '.') }}</td></tr>
            <tr class="total"><td colspan="5">TOTAL PENGELUARAN</td><td class="right">{{ number_format($rekap['total_keluar'], 0, ',', '.') }}</td></tr>
            <tr class="balance"><td colspan="5">SALDO AKHIR KAS</td><td class="right">{{ number_format($rekap['saldo_akhir'], 0, ',', '.') }}</td></tr>
        </tbody>
    </table>

    <table class="signature">
        <tr><td>Ketua Himpunan</td><td>Bendahara Umum</td></tr>
        <tr><td class="sign-space"></td><td class="sign-space"></td></tr>
        <tr><td>(________________________)</td><td>(________________________)</td></tr>
    </table>
</body>
</html>
