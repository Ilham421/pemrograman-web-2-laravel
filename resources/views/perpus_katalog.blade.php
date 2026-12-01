<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog E-Perpustakaan</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; padding: 42px 20px; background: #edf8f4; color: #123b32; font-family: Arial, sans-serif; }
        main { max-width: 1050px; margin: auto; padding: 32px; border-radius: 18px; background: white; box-shadow: 0 16px 48px #14532d12; }
        h1 { margin-top: 0; }
        .stock { color: #047857; font-weight: 700; }
        .empty { color: #b91c1c; }
        .table-wrap { overflow-x: auto; margin: 24px 0; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 13px 10px; border-bottom: 1px solid #e2e8f0; }
        th { background: #f0fdf4; color: #36534a; }
        .actions { white-space: nowrap; }
        a { display: inline-block; margin: 3px; padding: 9px 12px; border-radius: 8px; background: #059669; color: white; font-weight: 700; text-decoration: none; }
        a.debug { background: #7c3aed; }
        a.warning { background: #b91c1c; }
    </style>
</head>
<body>
<main>
    <h1>Katalog Buku E-Perpustakaan Kampus</h1>
    <p>Pilih buku untuk melihat detail dan menjalankan simulasi peminjaman.</p>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Kode Buku</th><th>Judul Buku</th><th>Penulis</th><th>Stok</th><th>Aksi Uji Coba</th></tr>
            </thead>
            <tbody>
                @foreach ($buku as $kode => $item)
                    <tr>
                        <td>{{ $kode }}</td>
                        <td>{{ $item['judul'] }}</td>
                        <td>{{ $item['penulis'] }}</td>
                        <td class="{{ $item['stok'] > 0 ? 'stock' : 'stock empty' }}">{{ $item['stok'] }}</td>
                        <td class="actions">
                            <a href="{{ url('/perpus/katalog/' . $kode) }}">Cek Detail / Pinjam</a>
                            <a class="debug" href="{{ url('/perpus/katalog/' . $kode . '?debug=1') }}">Debug</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <a class="warning" href="{{ url('/perpus/katalog/BK-999') }}">Uji Error 404</a>
</main>
</body>
</html>
