<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail {{ $matkul['nama'] }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            font-family: Arial, sans-serif;
            color: #233044;
            background: #f3f6fa;
        }

        main {
            max-width: 720px;
            margin: 0 auto;
        }

        .card {
            padding: 30px;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(35, 48, 68, .08);
        }

        h1 {
            margin-top: 0;
            color: #234e86;
        }

        dl {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 14px 18px;
        }

        dt {
            font-weight: bold;
            color: #526174;
        }

        dd {
            margin: 0;
            line-height: 1.6;
        }

        .button {
            display: inline-block;
            margin-top: 24px;
            padding: 10px 15px;
            border-radius: 7px;
            color: #fff;
            background: #285d9b;
            text-decoration: none;
        }

        .button:hover {
            background: #1d4778;
        }

        @media (max-width: 520px) {
            dl {
                grid-template-columns: 1fr;
                gap: 6px;
            }

            dd {
                margin-bottom: 10px;
            }
        }
    </style>
</head>

<body>
    <main>
        <article class="card">
            <h1>{{ $matkul['nama'] }}</h1>
            <dl>
                <dt>Kode</dt>
                <dd>{{ $matkul['kode'] }}</dd>
                <dt>Nama Mata Kuliah</dt>
                <dd>{{ $matkul['nama'] }}</dd>
                <dt>SKS</dt>
                <dd>{{ $matkul['sks'] }}</dd>
                <dt>Dosen</dt>
                <dd>{{ $matkul['dosen'] }}</dd>
                <dt>Deskripsi</dt>
                <dd>{{ $matkul['deskripsi'] }}</dd>
            </dl>
            <a class="button" href="{{ url('/matakuliah') }}">&larr; Kembali ke Katalog</a>
        </article>
    </main>
</body>

</html>