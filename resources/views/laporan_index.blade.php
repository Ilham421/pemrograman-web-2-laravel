<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan Kas Himpunan Mahasiswa</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 34px 18px; background: #eef2f7; color: #172033; font-family: 'Segoe UI', Arial, sans-serif; }
        main { max-width: 1120px; margin: auto; }
        .card { padding: 25px; border: 1px solid #e1e8f0; border-radius: 16px; background: #fff; box-shadow: 0 12px 30px rgba(15, 23, 42, .07); }
        h1 { margin: 0 0 7px; color: #10243e; font-size: clamp(1.5rem, 3.5vw, 2rem); }
        .subtitle { margin: 0 0 22px; color: #64748b; }
        .toolbar { display: flex; flex-wrap: wrap; align-items: end; gap: 10px; margin-bottom: 20px; }
        .filter { display: flex; flex-wrap: wrap; align-items: end; gap: 8px; margin-right: auto; }
        label { display: block; margin-bottom: 5px; font-size: .85rem; font-weight: 700; }
        select, button, .button { min-height: 40px; padding: 9px 13px; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; color: #172033; font: inherit; text-decoration: none; }
        button, .button { display: inline-flex; align-items: center; justify-content: center; border: 0; background: #2563eb; color: #fff; font-weight: 700; cursor: pointer; }
        .button.pdf { background: #b91c1c; }
        .button.csv { background: #047857; }
        .button.back { background: #475569; }
        button:hover, .button:hover { filter: brightness(.92); }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 12px 10px; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; color: #475569; font-size: .84rem; }
        .number, .money { text-align: right; white-space: nowrap; }
        .badge { display: inline-block; padding: 5px 9px; border-radius: 999px; font-size: .78rem; font-weight: 700; }
        .income { background: #dcfce7; color: #166534; }
        .expense { background: #fee2e2; color: #991b1b; }
        .empty { padding: 24px; color: #64748b; text-align: center; }
        .summary { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-top: 20px; }
        .summary-card { padding: 16px; border: 1px solid #e2e8f0; border-radius: 11px; background: #f8fafc; }
        .summary-card span { display: block; margin-bottom: 7px; color: #64748b; font-size: .86rem; }
        .summary-card strong { font-size: 1.18rem; }
        .summary-card.balance { border-color: #bfdbfe; background: #eff6ff; color: #1e40af; }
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
        <h1>Laporan Keuangan Kas Himpunan Mahasiswa (Kategori: {{ $kategori_aktif }})</h1>
        <p class="subtitle">Rekap transaksi kas himpunan mahasiswa periode November 2026.</p>

        <div class="toolbar no-print">
            <a class="button back" href="{{ url('/') }}">Kembali ke Beranda</a>
            <form class="filter" method="GET" action="{{ url('/laporan') }}">
                <div>
                    <label for="kategori">Filter kategori</label>
                    <select id="kategori" name="kategori">
                        <option value="Semua" {{ $kategori_aktif === 'Semua' ? 'selected' : '' }}>Semua</option>
                        <option value="Pemasukan" {{ $kategori_aktif === 'Pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="Pengeluaran" {{ $kategori_aktif === 'Pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                </div>
                <button type="submit">Terapkan Filter</button>
            </form>
            <a class="button pdf" href="{{ url('/laporan/pdf') . '?' . http_build_query(['kategori' => $kategori_aktif, 'mode' => 'stream']) }}" target="_blank" rel="noopener">Preview PDF</a>
            <a class="button pdf" href="{{ url('/laporan/pdf') . '?' . http_build_query(['kategori' => $kategori_aktif, 'mode' => 'download']) }}">Download PDF</a>
            <a class="button csv" href="{{ url('/laporan/excel') . '?' . http_build_query(['kategori' => $kategori_aktif]) }}">Export Excel (CSV)</a>
            <button type="button" onclick="window.print()">Cetak Langsung</button>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th><th>Kode</th><th>Tanggal</th><th>Keterangan Transaksi</th><th>Kategori</th><th class="money">Nominal (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksi as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item['kode'] }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($item['tanggal'])->format('d-m-Y') }}</td>
                            <td>{{ $item['keterangan'] }}</td>
                            <td><span class="badge {{ $item['kategori'] === 'Pemasukan' ? 'income' : 'expense' }}">{{ $item['kategori'] }}</span></td>
                            <td class="money">{{ number_format($item['nominal'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="6">Tidak ada transaksi untuk kategori ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="summary">
            <div class="summary-card"><span>Total Pemasukan</span><strong>Rp {{ number_format($rekap['total_masuk'], 0, ',', '.') }}</strong></div>
            <div class="summary-card"><span>Total Pengeluaran</span><strong>Rp {{ number_format($rekap['total_keluar'], 0, ',', '.') }}</strong></div>
            <div class="summary-card balance"><span>Saldo Akhir Kas</span><strong>Rp {{ number_format($rekap['saldo_akhir'], 0, ',', '.') }}</strong></div>
        </div>
    </section>
</main>
</body>
</html>
