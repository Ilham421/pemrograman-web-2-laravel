<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail {{ $lab['nama_lab'] }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            font-family: Arial, sans-serif;
            color: #263547;
            background: #f3f6fa;
        }

        main {
            max-width: 760px;
            margin: 0 auto;
        }

        .card {
            padding: 30px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 8px 26px rgba(38, 53, 71, .08);
        }

        h1 {
            margin-top: 0;
            color: #214f79;
        }

        dl {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 14px 18px;
        }

        dt {
            font-weight: bold;
            color: #53647a;
        }

        dd {
            margin: 0;
            line-height: 1.6;
        }

        ul {
            margin: 0;
            padding-left: 20px;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            color: #fff;
            font-size: .85rem;
            font-weight: bold;
        }

        .available {
            background: #21864b;
        }

        .maintenance {
            background: #c83d42;
        }

        .button {
            display: inline-block;
            margin-top: 24px;
            padding: 10px 15px;
            border-radius: 7px;
            color: #fff;
            background: #285d88;
            text-decoration: none;
        }

        .button:hover {
            background: #1d4568;
        }

        @media (max-width: 560px) {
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
            <h1>{{ $lab['nama_lab'] }}</h1>
            <dl>
                <dt>Kode Laboratorium</dt>
                <dd>{{ $lab['kode_lab'] }}</dd>
                <dt>Nama Laboratorium</dt>
                <dd>{{ $lab['nama_lab'] }}</dd>
                <dt>Penanggung Jawab</dt>
                <dd>{{ $lab['penanggung_jawab'] }}</dd>
                <dt>Kapasitas PC</dt>
                <dd>{{ $lab['kapasitas_pc'] }} unit</dd>
                <dt>Status</dt>
                <dd>
                    <span class="badge {{ $lab['status'] === 'Tersedia' ? 'available' : 'maintenance' }}">
                        {{ $lab['status'] }}
                    </span>
                </dd>
                <dt>Fasilitas</dt>
                <dd>
                    <ul>
                        @foreach ($lab['fasilitas'] as $fasilitas)
                            <li>{{ $fasilitas }}</li>
                        @endforeach
                    </ul>
                </dd>
            </dl>
            <a class="button" href="{{ url('/laboratorium') }}">&larr; Kembali ke Direktori</a>
        </article>
    </main>
</body>

</html>