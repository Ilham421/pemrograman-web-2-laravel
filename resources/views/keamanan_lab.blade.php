<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratorium Pengujian Keamanan Web Laravel</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; padding: 34px 18px; background: #eef2f7; color: #172033; font-family: 'Segoe UI', Arial, sans-serif; }
        main { max-width: 1180px; margin: auto; }
        header, .panel { padding: 24px; border: 1px solid #e1e8f0; border-radius: 16px; background: #fff; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
        header { margin-bottom: 22px; background: linear-gradient(135deg, #10243e, #1d4ed8); color: #fff; }
        h1 { margin: 0 0 10px; font-size: clamp(1.55rem, 3.8vw, 2.2rem); }
        header p { margin: 0; color: #dbeafe; }
        .back { display: inline-block; margin-top: 16px; color: #fff; font-weight: 700; text-decoration: none; }
        .columns { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 22px; align-items: start; }
        .panel h2 { margin: 0 0 7px; font-size: 1.2rem; }
        .intro { margin: 0 0 18px; color: #64748b; font-size: .92rem; line-height: 1.5; }
        label { display: block; margin: 12px 0 6px; font-size: .9rem; font-weight: 700; }
        input, select, textarea { width: 100%; padding: 11px 12px; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; color: #172033; font: inherit; }
        textarea { min-height: 105px; resize: vertical; }
        button { margin-top: 14px; padding: 10px 16px; border: 0; border-radius: 8px; background: #2563eb; color: #fff; font: inherit; font-weight: 700; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        .payloads { margin: 16px 0; padding: 13px 15px; border: 1px solid #fde68a; border-radius: 10px; background: #fffbeb; color: #78350f; font-size: .87rem; line-height: 1.8; }
        code { overflow-wrap: anywhere; font-family: ui-monospace, SFMono-Regular, Consolas, monospace; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 11px 9px; border-bottom: 1px solid #e2e8f0; }
        th { color: #475569; font-size: .82rem; }
        .empty { color: #64748b; text-align: center; }
        .flash, .validation, .comment { margin: 13px 0; padding: 12px 14px; border-radius: 9px; overflow-wrap: anywhere; }
        .flash { background: #dcfce7; color: #166534; }
        .validation { background: #fee2e2; color: #991b1b; }
        .comment { border: 1px solid #e2e8f0; background: #f8fafc; }
        .comment strong { display: block; margin-bottom: 5px; }
        .comment p { margin: 0; white-space: pre-wrap; }
        .comments { display: grid; gap: 10px; margin-top: 18px; }
        @media (max-width: 820px) { .columns { grid-template-columns: minmax(0, 1fr); } }
    </style>
</head>
<body>
<main>
    <header>
        <h1>Laboratorium Pengujian Keamanan Web Laravel (Anti-XSS &amp; Anti-SQL Injection)</h1>
        <p>Uji pencarian anggota yang aman, validasi input, dan Blade escaping untuk komentar.</p>
        <a class="back" href="{{ url('/') }}">&laquo; Kembali ke Halaman Utama</a>
    </header>

    <div class="columns">
        <section class="panel">
            <h2>Pencarian Anggota</h2>
            <p class="intro">Pencarian menggunakan Eloquent parameter binding, dengan kolom pengurutan yang dibatasi whitelist.</p>

            <form method="GET" action="{{ url('/lab-keamanan') }}">
                <label for="q">Kata kunci kode anggota atau nama</label>
                <input id="q" name="q" type="search" value="{{ $keyword }}" maxlength="255">

                <label for="sort">Urutkan berdasarkan</label>
                <select id="sort" name="sort">
                    <option value="kode_anggota" {{ $sort === 'kode_anggota' ? 'selected' : '' }}>Kode anggota</option>
                    <option value="nama" {{ $sort === 'nama' ? 'selected' : '' }}>Nama</option>
                </select>
                <button type="submit">Cari Data</button>
            </form>

            <div class="payloads">
                <strong>Contoh payload uji SQL Injection (akan diperlakukan sebagai teks):</strong><br>
                <code>' OR '1'='1</code><br>
                <code>' UNION SELECT 1,2,3 --</code>
            </div>

            <div class="table-wrap">
                <table>
                    <thead><tr><th>Kode</th><th>Nama Anggota</th><th>Email Kampus</th></tr></thead>
                    <tbody>
                        @forelse ($anggota as $a)
                            <tr>
                                <td>{{ $a->kode_anggota }}</td>
                                <td>{{ $a->nama }}</td>
                                <td>{{ $a->email }}</td>
                            </tr>
                        @empty
                            <tr><td class="empty" colspan="3">Data tidak ditemukan (Payload SQLi berhasil ditangkal).</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <h2>Papan Komentar</h2>
            <p class="intro">Komentar divalidasi di server, dilindungi CSRF, dan ditampilkan dengan Blade Auto-Escaping.</p>

            @if (session('sukses'))
                <div class="flash" role="status">{{ session('sukses') }}</div>
            @endif

            @if ($errors->any())
                <div class="validation" role="alert">
                    <strong>Periksa kembali input:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ url('/lab-keamanan/komentar') }}">
                @csrf
                <label for="pengirim">Nama pengirim</label>
                <input id="pengirim" name="pengirim" type="text" maxlength="60" value="{{ old('pengirim') }}" required>

                <label for="isi_komentar">Komentar</label>
                <textarea id="isi_komentar" name="isi_komentar" maxlength="300" placeholder="<script>alert('XSS')</script>" required>{{ old('isi_komentar') }}</textarea>
                <button type="submit">Kirim Komentar</button>
            </form>

            <div class="comments" aria-label="Komentar terbaru">
                @forelse ($komentar as $k)
                    <article class="comment">
                        <strong>{{ $k->pengirim }}</strong>
                        <p>{{ $k->isi_komentar }}</p>
                    </article>
                @empty
                    <p class="intro">Belum ada komentar. Jadilah yang pertama berkomentar.</p>
                @endforelse
            </div>
        </section>
    </div>
</main>
</body>
</html>
