<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Evaluasi IP</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; background: #f1f5f9; color: #172554; font-family: Arial, sans-serif; }
        main { width: min(100%, 640px); padding: 34px; border-radius: 18px; background: white; box-shadow: 0 16px 48px #0f172a12; }
        h1 { margin-top: 0; }
        .details { padding: 18px; border-radius: 12px; background: #f8fafc; line-height: 1.9; }
        .alert { margin: 20px 0; padding: 16px; border-radius: 10px; line-height: 1.6; }
        .danger { background: #fef2f2; color: #991b1b; }
        .success { background: #f0fdf4; color: #166534; }
        a { display: inline-block; margin-top: 22px; padding: 12px 16px; border-radius: 9px; background: #2563eb; color: white; font-weight: 700; text-decoration: none; }
    </style>
</head>
<body>
<main>
    <h1>Hasil Evaluasi Indeks Prestasi (IP)</h1>
    @if ($pesan_error)
        <div class="alert danger"><strong>Peringatan Sistem (Tertangkap Blok Try-Catch):</strong><br>{{ $pesan_error }}</div>
    @endif
    <div class="details">
        <div><strong>NIM:</strong> {{ $nim }}</div>
        <div><strong>Nama Mahasiswa:</strong> {{ $mhs['nama'] }}</div>
        <div><strong>Program Studi:</strong> {{ $mhs['prodi'] }}</div>
        <div><strong>Total SKS Diambil:</strong> {{ $mhs['total_sks'] }}</div>
    </div>
    @if (!$pesan_error)
        <div class="alert success">
            <strong>IP Semester: {{ $ip }}</strong><br>
            Maksimal SKS Semester Depan: {{ $kuota_sks }} SKS
        </div>
    @endif
    <a href="{{ url('/uji-nilai') }}">&laquo; Kembali ke Kalkulator Nilai</a>
</main>
</body>
</html>
