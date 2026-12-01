<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Koleksi Buku Perpustakaan Digital Kampus</title>
    <style>
        @page { margin: 32px 38px; }
        body { color: #17352b; font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; }
        .letterhead { padding-bottom: 12px; border-bottom: 3px double #047857; text-align: center; }
        .letterhead h1 { margin: 0 0 5px; color: #065f46; font-size: 16px; }
        .letterhead p { margin: 2px 0; }
        h2 { margin: 18px 0 12px; font-size: 14px; text-align: center; }
        .meta { margin: 15px 0; }
        .meta td { padding: 4px 6px; border: 0; }
        table { width: 100%; border-collapse: collapse; }
        .data th, .data td { padding: 7px 6px; border: 1px solid #94a3b8; }
        .data th { background: #ecfdf5; text-align: left; }
        .right { text-align: right; }
        .total td { background: #f0fdf4; font-weight: bold; }
        .signature { margin-top: 34px; text-align: center; }
        .signature td { width: 50%; padding: 4px 20px; border: 0; }
        .sign-space { height: 58px; }
    </style>
</head>
<body>
    <header class="letterhead">
        <h1>PERPUSTAKAAN DIGITAL KAMPUS</h1>
        <p>Perpustakaan Digital • Layanan Informasi dan Koleksi Akademik</p>
        <p>Laporan inventaris koleksi buku dan ketersediaan stok</p>
    </header>

    <h2>LAPORAN KOLEKSI &amp; STOK BUKU E-PERPUSTAKAAN</h2>
    <table class="meta">
        <tr><td><strong>Tanggal Cetak</strong></td><td>: {{ $tanggal_cetak }}</td></tr>
        <tr><td><strong>Filter Status</strong></td><td>: {{ $status_aktif }}</td></tr>
        <tr><td><strong>Jumlah Judul</strong></td><td>: {{ $rekap['total_judul'] }} judul</td></tr>
    </table>

    <table class="data">
        <thead>
            <tr><th>No</th><th>Kode Buku</th><th>Judul Buku</th><th>Penulis</th><th class="right">Stok</th><th>Status</th></tr>
        </thead>
        <tbody>
            @foreach ($buku as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item['kode_buku'] }}</td>
                    <td>{{ $item['judul_buku'] }}</td>
                    <td>{{ $item['penulis'] }}</td>
                    <td class="right">{{ $item['stok'] }}</td>
                    <td>{{ (int) $item['stok'] === 0 ? 'Habis' : 'Tersedia' }}</td>
                </tr>
            @endforeach
            <tr class="total"><td colspan="4">TOTAL EKSEMPLAR</td><td class="right">{{ number_format($rekap['total_eksemplar'], 0, ',', '.') }}</td><td></td></tr>
            <tr class="total"><td colspan="4">JUMLAH STOK HABIS</td><td class="right">{{ $rekap['jumlah_habis'] }}</td><td>judul</td></tr>
        </tbody>
    </table>

    <table class="signature">
        <tr><td>Kepala Perpustakaan</td><td>Petugas Administrasi</td></tr>
        <tr><td class="sign-space"></td><td class="sign-space"></td></tr>
        <tr><td>(________________________)</td><td>(________________________)</td></tr>
    </table>
</body>
</html>
