<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator IP Mahasiswa</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; padding: 42px 20px; background: #f1f5f9; color: #172554; font-family: Arial, sans-serif; }
        main { max-width: 1000px; margin: auto; padding: 32px; border-radius: 18px; background: white; box-shadow: 0 16px 48px #0f172a12; }
        h1 { margin-top: 0; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin: 24px 0; }
        th, td { padding: 14px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #eff6ff; }
        .actions { display: flex; flex-wrap: wrap; gap: 8px; }
        .button { display: inline-block; padding: 9px 12px; border-radius: 8px; background: #2563eb; color: white; font-size: 14px; font-weight: 700; text-decoration: none; white-space: nowrap; }
        .debug { background: #7c3aed; }
        .warning { color: #b91c1c; font-weight: 700; }
    </style>
</head>
<body>
<main>
    <h1>Panel Simulasi Error Handling &amp; Debugging</h1>
    <p>Hitung IP semester, uji data tanpa SKS, atau gunakan debugging untuk memeriksa data mahasiswa.</p>
    <div class="table-wrap">
        <table>
            <thead><tr><th>NIM</th><th>Nama Mahasiswa</th><th>Total Mutu</th><th>Total SKS</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach ($mahasiswa as $nim => $mhs)
                    <tr>
                        <td>{{ $nim }}</td>
                        <td>{{ $mhs['nama'] }}</td>
                        <td>{{ $mhs['total_mutu'] }}</td>
                        <td>{{ $mhs['total_sks'] }}</td>
                        <td>
                            <div class="actions">
                                <a class="button" href="{{ url('/uji-nilai/hitung/' . $nim) }}">Hitung IP</a>
                                <a class="button debug" href="{{ url('/uji-nilai/hitung/' . $nim . '?debug=1') }}">Debug dd()</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <a class="warning" href="{{ url('/uji-nilai/hitung/99999999') }}">Uji Error 404</a>
</main>
</body>
</html>
