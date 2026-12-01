<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direktori Laboratorium Komputer</title>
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
            max-width: 1100px;
            margin: 0 auto;
        }

        .card {
            padding: 30px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 8px 26px rgba(38, 53, 71, .08);
        }

        h1 {
            margin: 0 0 8px;
            color: #214f79;
        }

        .summary {
            color: #5b6878;
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 22px 0;
        }

        .filters a {
            padding: 9px 14px;
            border: 1px solid #d5dee8;
            border-radius: 8px;
            color: #31516f;
            text-decoration: none;
        }

        .filters a:hover,
        .filters a.active {
            color: #fff;
            background: #285d88;
            border-color: #285d88;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th,
        td {
            padding: 14px 12px;
            border-bottom: 1px solid #e6ebf0;
        }

        th {
            color: #495b70;
            background: #f7f9fb;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            color: #fff;
            font-size: .85rem;
            font-weight: bold;
            white-space: nowrap;
        }

        .available {
            background: #21864b;
        }

        .maintenance {
            background: #c83d42;
        }

        .button {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 7px;
            color: #fff;
            background: #285d88;
            text-decoration: none;
            white-space: nowrap;
        }

        .button:hover {
            background: #1d4568;
        }

        .empty {
            padding: 24px;
            color: #68778a;
            text-align: center;
        }
    </style>
</head>

<body>
    <main>
        <section class="card">
            <h1>Direktori Laboratorium Komputer</h1>
            <p class="summary">
                @if ($status_filter)
                    Menampilkan {{ count($daftar_lab) }} laboratorium berstatus
                    <strong>{{ $status_filter }}</strong>.
                @else
                    Menampilkan {{ count($daftar_lab) }} laboratorium kampus.
                @endif
                Total kapasitas daftar ini: <strong>{{ $total_pc }} unit PC</strong>.
            </p>

            <nav class="filters" aria-label="Filter laboratorium">
                <a class="{{ $status_filter === null ? 'active' : '' }}" href="{{ url('/laboratorium') }}">Semua Lab</a>
                <a class="{{ $status_filter === 'Tersedia' ? 'active' : '' }}"
                    href="{{ url('/laboratorium/status/Tersedia') }}">Tersedia</a>
                <a class="{{ $status_filter === 'Sedang Maintenance' ? 'active' : '' }}"
                    href="{{ url('/laboratorium/status/Sedang-Maintenance') }}">Maintenance</a>
            </nav>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Kode Lab</th>
                            <th scope="col">Nama Laboratorium</th>
                            <th scope="col">Penanggung Jawab</th>
                            <th scope="col">Kapasitas PC</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftar_lab as $lab)
                            <tr>
                                <td>{{ $lab['kode_lab'] }}</td>
                                <td>{{ $lab['nama_lab'] }}</td>
                                <td>{{ $lab['penanggung_jawab'] }}</td>
                                <td>{{ $lab['kapasitas_pc'] }} unit</td>
                                <td>
                                    <span class="badge {{ $lab['status'] === 'Tersedia' ? 'available' : 'maintenance' }}">
                                        {{ $lab['status'] }}
                                    </span>
                                </td>
                                <td>
                                    <a class="button" href="{{ url('/laboratorium/detail/' . $lab['kode_lab']) }}">Lihat
                                        Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="empty" colspan="6">Tidak ada laboratorium untuk status ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>

</html>