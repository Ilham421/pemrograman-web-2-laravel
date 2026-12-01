<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku {{ $kode }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; background: #edf8f4; color: #123b32; font-family: Arial, sans-serif; }
        main { width: min(100%, 620px); padding: 32px; border-radius: 18px; background: white; box-shadow: 0 16px 48px #14532d12; }
        h1 { margin-top: 0; }
        label { display: block; margin: 20px 0 8px; font-weight: 700; }
        input { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit; }
        button, .back { display: inline-block; margin-top: 16px; padding: 12px 16px; border: 0; border-radius: 9px; background: #059669; color: white; font: inherit; font-weight: 700; text-decoration: none; cursor: pointer; }
        .back { background: #475569; }
        .alert { margin: 18px 0; padding: 14px; border-radius: 10px; line-height: 1.6; }
        .danger { background: #fef2f2; color: #991b1b; }
        .success { background: #f0fdf4; color: #166534; }
    </style>
</head>
<body>
<main>
    <h1>{{ $buku['judul'] }}</h1>
    <p><strong>Kode:</strong> {{ $kode }}</p>
    <p><strong>Penulis:</strong> {{ $buku['penulis'] }}</p>
    <p><strong>Stok:</strong> {{ $buku['stok'] }}</p>
    @if ($pesan_error)
        <div class="alert danger"><strong>Peminjaman tidak dapat diproses:</strong> {{ $pesan_error }}</div>
    @endif
    @if ($hasil_peminjaman)
        <div class="alert success">
            Simulasi peminjaman {{ $hasil_peminjaman['hari'] }} hari berhasil.<br>
            Hari terlambat: {{ $hasil_peminjaman['hari_terlambat'] }}<br>
            Denda simulasi: Rp {{ number_format($hasil_peminjaman['denda'], 0, ',', '.') }}
        </div>
    @endif
    @if ($buku['stok'] > 0)
        <form method="POST" action="{{ url('/perpus/pinjam/' . $kode) }}">
            @csrf
            <label for="hari">Lama peminjaman (hari, maksimal 3650)</label>
            <input id="hari" name="hari" type="number" min="1" max="3650" value="{{ old('hari', 7) }}" required>
            <button type="submit">Simulasikan Peminjaman</button>
        </form>
    @else
        <p class="alert danger">Peminjaman tidak tersedia sampai stok buku tersedia kembali.</p>
    @endif
    <a class="back" href="{{ url('/perpus/katalog') }}">Kembali ke Katalog</a>
</main>
</body>
</html>
