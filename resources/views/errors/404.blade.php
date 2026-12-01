<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; background: #f1f5f9; color: #172554; font-family: Arial, sans-serif; }
        .card { width: min(100%, 560px); padding: 44px 36px; border-radius: 20px; background: white; text-align: center; box-shadow: 0 20px 60px #0f172a18; }
        h1 { margin: 0; color: #2563eb; font-size: clamp(76px, 18vw, 128px); line-height: 1; }
        h2 { margin: 18px 0; font-size: 24px; }
        p { color: #64748b; line-height: 1.6; }
        .pesan-khusus { margin: 20px 0; padding: 14px; border-radius: 10px; background: #fff7ed; color: #9a3412; overflow-wrap: anywhere; }
        a { display: inline-block; margin-top: 12px; padding: 12px 18px; border-radius: 10px; background: #2563eb; color: white; font-weight: 700; text-decoration: none; }
    </style>
</head>
<body>
<main class="card">
    <h1>404</h1>
    <h2>Oops! Data atau Halaman Tidak Ditemukan</h2>
    @if (isset($exception) && $exception->getMessage())
        <div class="pesan-khusus">Detail: {{ $exception->getMessage() }}</div>
    @else
        <p>Alamat URL yang kamu tuju tidak tersedia di dalam sistem kami.</p>
    @endif
    <a href="{{ url('/uji-nilai') }}">&laquo; Kembali ke Halaman Kalkulator Nilai</a>
</main>
</body>
</html>
