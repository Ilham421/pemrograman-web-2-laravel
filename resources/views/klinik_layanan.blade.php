<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Klinik</title>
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

        ul {
            display: grid;
            gap: 12px;
            padding: 0;
            list-style: none;
        }

        li {
            padding: 16px;
            border: 1px solid #dce9e5;
            border-radius: 10px;
        }

        li a {
            color: #176b58;
            font-weight: bold;
            text-decoration: none;
        }

        li a:hover {
            text-decoration: underline;
        }

        .back {
            display: inline-block;
            margin-top: 12px;
            color: #176b58;
        }
    </style>
</head>

<body>
    <main>
        <section class="card">
            <h1>Layanan Klinik</h1>
            <p>Pilih poli untuk melihat jadwal dan informasi layanan:</p>
            <ul>
                <li><a href="{{ url('/klinik/poli/Poli-Umum') }}">Poli Umum</a></li>
                <li><a href="{{ url('/klinik/poli/Poli-Gigi') }}">Poli Gigi</a></li>
                <li><a href="{{ url('/klinik/poli/Poli-Konseling-Mahasiswa') }}">Poli Konseling Mahasiswa</a></li>
            </ul>
            <a class="back" href="{{ url('/klinik') }}">&larr; Kembali ke beranda klinik</a>
        </section>
    </main>
</body>

</html>