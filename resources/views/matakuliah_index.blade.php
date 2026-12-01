<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Mata Kuliah</title>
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
            max-width: 1000px;
            margin: 0 auto;
        }

        .card {
            padding: 28px;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(35, 48, 68, .08);
        }

        h1 {
            margin-top: 0;
            color: #234e86;
        }

        .summary {
            color: #526174;
        }

        .table-wrap {
            overflow-x: auto;
            margin-top: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th,
        td {
            padding: 14px 12px;
            border-bottom: 1px solid #e5eaf0;
        }

        th {
            color: #42536a;
            background: #f7f9fc;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            color: #fff;
            font-size: .85rem;
            font-weight: bold;
        }

        .wajib {
            background: #21864b;
        }

        .peminatan {
            background: #e88318;
        }

        .button {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 7px;
            color: #fff;
            background: #285d9b;
            text-decoration: none;
            white-space: nowrap;
        }

        .button:hover {
            background: #1d4778;
        }
    </style>
</head>

<body>
    <main>
        <section class="card">
            <h1>Katalog Mata Kuliah</h1>
            <p class="summary">
                Terdapat <strong>{{ count($daftar_matkul) }} mata kuliah</strong>
                dengan akumulasi <strong>{{ $total_sks }} SKS</strong>.
            </p>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Kode</th>
                            <th scope="col">Nama Mata Kuliah</th>
                            <th scope="col">SKS</th>
                            <th scope="col">Semester</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Silabus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftar_matkul as $matkul)
                            <tr>
                                <td>{{ $matkul['kode'] }}</td>
                                <td>{{ $matkul['nama'] }}</td>
                                <td>{{ $matkul['sks'] }}</td>
                                <td>{{ $matkul['semester'] }}</td>
                                <td>
                                    <span class="badge {{ $matkul['kategori'] === 'Wajib' ? 'wajib' : 'peminatan' }}">
                                        {{ $matkul['kategori'] }}
                                    </span>
                                </td>
                                <td>
                                    <a class="button" href="{{ url('/matakuliah/' . $matkul['kode']) }}">Lihat Silabus</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>

</html>