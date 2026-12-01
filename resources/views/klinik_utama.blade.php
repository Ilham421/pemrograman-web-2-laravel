<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $nama_klinik }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            font-family: Arial, sans-serif;
            color: #183b35;
            background: #f3f7f6;
        }

        main {
            max-width: 760px;
            margin: 0 auto;
        }

        .card {
            padding: 32px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(24, 59, 53, .08);
        }

        h1 {
            margin-top: 0;
            color: #176b58;
        }

        p {
            line-height: 1.7;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 24px;
        }

        nav a {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 8px;
            color: #fff;
            background: #176b58;
            text-decoration: none;
        }

        nav a:hover {
            background: #105344;
        }
    </style>
</head>

<body>
    <main>
        <section class="card">
            <h1>{{ $nama_klinik }}</h1>
            <p>Selamat datang di layanan kesehatan kampus.</p>
            <p><strong>Jam operasional:</strong> {{ $jam_operasional }}</p>
            <p><strong>Kepala klinik:</strong> {{ $kepala_klinik }}</p>
            <nav aria-label="Navigasi klinik">
                <a href="{{ url('/klinik/layanan') }}">Lihat Layanan</a>
                <a href="{{ url('/klinik/kontak') }}">Kontak Darurat</a>
            </nav>
        </section>
    </main>
</body>

</html>