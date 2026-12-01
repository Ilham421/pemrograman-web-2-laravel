<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Koleksi &amp; Stok Buku E-Perpustakaan</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 34px 18px; background: #eff6f2; color: #17352b; font-family: 'Segoe UI', Arial, sans-serif; }
        main { max-width: 1120px; margin: auto; }
        .card { padding: 25px; border: 1px solid #d5e7dd; border-radius: 16px; background: #fff; box-shadow: 0 12px 30px rgba(6, 78, 59, .07); }
        h1 { margin: 0 0 7px; color: #064e3b; font-size: clamp(1.5rem, 3.5vw, 2rem); }
        .subtitle { margin: 0 0 22px; color: #64748b; }
        .toolbar { display: flex; flex-wrap: wrap; align-items: end; gap: 10px; margin-bottom: 20px; }
        .filter { display: flex; flex-wrap: wrap; align-items: end; gap: 8px; margin-right: auto; }
        label { display: block; margin-bottom: 5px; font-size: .85rem; font-weight: 700; }
        select, button, .button { min-height: 40px; padding: 9px 13px; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; color: #172033; font: inherit; text-decoration: none; }
        button, .button { display: inline-flex; align-items: center; justify-content: center; border: 0; background: #047857; color: #fff; font-weight: 700; cursor: pointer; }
        .button.pdf { background: #b91c1c; }
        .button.csv { background: #047857; }
        .button.back { background: #475569; }
        button:hover, .button:hover { filter: brightness(.92); }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 12px 10px; border-bottom: 1px solid #e2e8f0; }
        th { background: #f0fdf4; color: #36534a; font-size: .84rem; }
        .number { text-align: right; }
        .stock { display: inline-block; padding: 5px 9px; border-radius: 999px; background: #dcfce7; color: #166534; font-size: .78rem; font-weight: 700; }
        .stock.out { background: #fee2e2; color: #991b1b; }
        .empty { padding: 24px; color: #64748b; text-align: center; }
        .summary { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-top: 20px; }
        .summary-card { padding: 16px; border: 1px solid #dbeafe; border-radius: 11px; background: #f8fafc; }
        .summary-card span { display: block; margin-bottom: 7px; color: #64748b; font-size: .86rem; }
        .summary-card strong { font-size: 1.18rem; }
        @media (max-width: 760px) { .summary { grid-template-columns: 1fr; } }
        @media print {
            body { padding: 0; background: #fff; }
            main { max-width: none; }
            .no-print { display: none !important; }
            .card { padding: 0; border: 0; box-shadow: none; }
            tr { break-inside: avoid; }
        }
    </style>
</head>
<body>
<main>
    <section class="card">
        <h1>Laporan Koleksi &amp; Stok Buku E-Perpustakaan (Status: {{ $status_aktif }})</h1>
        <p class="subtitle">Rekapitulasi koleksi dan ketersediaan buku Perpustakaan Digital Kampus.</p>

        <div class="toolbar no-print">
            <a class="button back" href="{{ url('/') }}">Kembali ke Beranda</a>
            <form class="filter" method="GET" action="{{ url('/perpus/laporan') }}">
                <div>
                    <label for="status">Filter status stok</label>
                    <select id="status" name="status">
                        <option value="Semua" {{ $status_aktif === 'Semua' ? 'selected' : '' }}>Semua</option>
                        <option value="Tersedia" {{ $status_aktif === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Habis" {{ $status_aktif === 'Habis' ? 'selected' : '' }}>Habis</option>
                    </select>
                </div>
                <button type="submit">Terapkan Filter</button>
            </form>
            <a class="button pdf" href="{{ url('/perpus/laporan/pdf') . '?' . http_build_query(['status' => $status_aktif, 'mode' => 'stream']) }}" target="_blank" rel="noopener">Preview PDF</a>
            <a class="button pdf" href="{{ url('/perpus/laporan/pdf') . '?' . http_build_query(['status' => $status_aktif, 'mode' => 'download']) }}">Download PDF</a>
            <a class="button csv" href="{{ url('/perpus/laporan/excel') . '?' . http_build_query(['status' => $status_aktif]) }}">Export Excel (CSV)</a>
            <button type="button" onclick="window.print()">Cetak Langsung</button>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>No</th><th>Kode Buku</th><th>Judul Buku</th><th>Penulis</th><th class="number">Stok</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse ($buku as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item['kode_buku'] }}</td>
                            <td>{{ $item['judul_buku'] }}</td>
                            <td>{{ $item['penulis'] }}</td>
                            <td class="number">{{ $item['stok'] }}</td>
                            <td><span class="stock {{ (int) $item['stok'] === 0 ? 'out' : '' }}">{{ (int) $item['stok'] === 0 ? 'Habis' : 'Tersedia' }}</span></td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="6">Tidak ada buku untuk status ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="summary">
            <div class="summary-card"><span>Total Judul</span><strong>{{ $rekap['total_judul'] }} buku</strong></div>
            <div class="summary-card"><span>Total Eksemplar</span><strong>{{ number_format($rekap['total_eksemplar'], 0, ',', '.') }} buku</strong></div>
            <div class="summary-card"><span>Jumlah Stok Habis</span><strong>{{ $rekap['jumlah_habis'] }} judul</strong></div>
        </div>
    </section>
</main>
</body>
</html>
