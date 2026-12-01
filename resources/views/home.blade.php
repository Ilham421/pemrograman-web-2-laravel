<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Praktikum Laravel | Pemrograman Web II</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #eef2f6;
            color: #0f172a;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .container { max-width: 1080px; margin: 36px auto; padding: 0 20px; }
        .hero {
            padding: 28px 32px;
            border-radius: 16px;
            background: linear-gradient(135deg, #0f172a 0%, #1d4ed8 100%);
            color: white;
            box-shadow: 0 18px 40px rgba(15, 23, 42, .16);
        }
        .eyebrow { margin: 0 0 10px; color: #bfdbfe; font-size: .76rem; font-weight: 800; letter-spacing: .14em; }
        h1 { margin: 0; font-size: clamp(1.7rem, 4vw, 2.45rem); line-height: 1.2; }
        .hero-copy { margin: 12px 0 20px; color: #dbeafe; }
        .identity { display: flex; flex-wrap: wrap; gap: 9px; }
        .identity span { padding: 8px 12px; border: 1px solid rgba(255, 255, 255, .22); border-radius: 999px; background: rgba(255, 255, 255, .1); color: #f8fafc; font-size: .9rem; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(440px, 1fr)); gap: 22px; margin-top: 28px; }
        .meeting {
            padding: 22px 24px;
            border-top: 4px solid #2563eb;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .06);
            transition: transform .18s ease, box-shadow .18s ease;
        }
        .meeting:hover { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(15, 23, 42, .1); }
        .meeting-header { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 17px; }
        .meeting-number { flex: 0 0 auto; padding: 6px 9px; border-radius: 999px; background: #dbeafe; color: #1e40af; font-size: .75rem; font-weight: 800; }
        h2 { margin: 0 0 5px; font-size: 1.15rem; }
        .topic { margin: 0; color: #64748b; font-size: .92rem; }
        .items { display: grid; gap: 9px; }
        .resource-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px 12px;
            padding: 10px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #f8fafc;
            transition: background .16s ease, border-color .16s ease;
        }
        .resource-row:hover { border-color: #bfdbfe; background: #eff6ff; }
        .resource-link { display: inline-flex; flex: 1 1 230px; align-items: center; gap: 10px; color: #0f172a; font-weight: 650; text-decoration: none; }
        .resource-link:hover { color: #1d4ed8; }
        .badge { flex: 0 0 auto; padding: 4px 9px; border-radius: 999px; font-size: .72rem; font-weight: 800; }
        .badge-latihan { background: #dbeafe; color: #1e40af; }
        .badge-tugas { background: #d1fae5; color: #065f46; }
        .badge-praktik { background: #ede9fe; color: #5b21b6; }
        .endpoint { flex: 0 0 auto; color: #475569; font-family: ui-monospace, SFMono-Regular, Consolas, monospace; font-size: .78rem; text-decoration: none; }
        .endpoint:hover { color: #1d4ed8; text-decoration: underline; }
        footer { padding: 24px 12px 8px; color: #64748b; font-size: .9rem; text-align: center; }
        a:focus-visible { outline: 3px solid #93c5fd; outline-offset: 3px; }
        @media (max-width: 520px) {
            .container { margin-top: 20px; padding: 0 14px; }
            .hero { padding: 24px 20px; }
            .grid { grid-template-columns: minmax(0, 1fr); gap: 16px; }
            .meeting { padding: 20px 17px; }
            .resource-link { flex-basis: 100%; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
<main class="container">
    <header class="hero">
        <p class="eyebrow">PORTAL PRAKTIKUM LARAVEL</p>
        <h1>Pemrograman Web II — Kumpulan Latihan &amp; Tugas</h1>
        <p class="hero-copy">Satu portal untuk membuka hasil latihan dan praktik setiap pertemuan.</p>
        <div class="identity" aria-label="Identitas mahasiswa">
            <span><strong>Nama:</strong> Mohamad Ilham</span>
            <span><strong>Kelas:</strong> 07TPLP015</span>
            <span><strong>Mata Kuliah:</strong> Pemrograman Web II</span>
        </div>
    </header>

    <section class="grid" aria-label="Daftar latihan dan tugas pertemuan">
        <article class="meeting">
            <div class="meeting-header">
                <span class="meeting-number">PT 13</span>
                <div>
                    <h2>Konsep MVC pada Laravel</h2>
                    <p class="topic">Pemisahan model, view, dan controller dalam aplikasi.</p>
                </div>
            </div>
            <div class="items">
                <div class="resource-row">
                    <a class="resource-link" href="{{ url('/matakuliah') }}">
                        <span class="badge badge-latihan">Latihan</span>
                        <span>Katalog Mata Kuliah</span>
                    </a>
                </div>
                <div class="resource-row">
                    <a class="resource-link" href="{{ url('/laboratorium') }}">
                        <span class="badge badge-tugas">Tugas</span>
                        <span>Direktori &amp; Inventaris Laboratorium</span>
                    </a>
                </div>
            </div>
        </article>

        <article class="meeting">
            <div class="meeting-header">
                <span class="meeting-number">PT 14</span>
                <div>
                    <h2>Autentikasi &amp; Otorisasi Web</h2>
                    <p class="topic">Login, identitas pengguna, dan pembatasan akses berbasis peran.</p>
                </div>
            </div>
            <div class="items">
                <div class="resource-row">
                    <a class="resource-link" href="{{ url('/login') }}">
                        <span class="badge badge-latihan">Latihan</span>
                        <span>Portal Akademik Multi-Role</span>
                    </a>
                </div>
                <div class="resource-row">
                    <a class="resource-link" href="{{ url('/perpus/login') }}">
                        <span class="badge badge-tugas">Tugas</span>
                        <span>Login &amp; Hak Akses E-Perpustakaan</span>
                    </a>
                </div>
            </div>
        </article>

        <article class="meeting">
            <div class="meeting-header">
                <span class="meeting-number">PT 15</span>
                <div>
                    <h2>RESTful API pada Aplikasi Web</h2>
                    <p class="topic">Mengelola data melalui endpoint JSON dan Fetch API.</p>
                </div>
            </div>
            <div class="items">
                <div class="resource-row">
                    <a class="resource-link" href="{{ url('/client-mahasiswa') }}">
                        <span class="badge badge-latihan">Latihan</span>
                        <span>Portal Konsumen API Mahasiswa</span>
                    </a>
                    <a class="endpoint" href="{{ url('/api/mahasiswa') }}">/api/mahasiswa</a>
                </div>
                <div class="resource-row">
                    <a class="resource-link" href="{{ url('/perpus/katalog-api') }}">
                        <span class="badge badge-tugas">Tugas</span>
                        <span>Katalog Buku E-Perpustakaan</span>
                    </a>
                    <a class="endpoint" href="{{ url('/api/buku') }}">/api/buku</a>
                </div>
            </div>
        </article>

        <article class="meeting">
            <div class="meeting-header">
                <span class="meeting-number">PT 16</span>
                <div>
                    <h2>Pengujian &amp; Debugging Web</h2>
                    <p class="topic">Pengujian fitur, validasi skenario, dan penanganan exception.</p>
                </div>
            </div>
            <div class="items">
                <div class="resource-row">
                    <a class="resource-link" href="{{ url('/uji-nilai') }}">
                        <span class="badge badge-latihan">Latihan</span>
                        <span>Kalkulator IP Mahasiswa</span>
                    </a>
                </div>
                <div class="resource-row">
                    <a class="resource-link" href="{{ url('/perpus/katalog') }}">
                        <span class="badge badge-tugas">Tugas</span>
                        <span>Peminjaman &amp; Stok Buku E-Perpustakaan</span>
                    </a>
                </div>
            </div>
        </article>

        <article class="meeting">
            <div class="meeting-header">
                <span class="meeting-number">PT 17</span>
                <div>
                    <h2>Membuat Laporan pada Aplikasi Web</h2>
                    <p class="topic">Filter, cetak langsung, dan ekspor laporan PDF serta CSV.</p>
                </div>
            </div>
            <div class="items">
                <div class="resource-row">
                    <a class="resource-link" href="{{ url('/laporan') }}">
                        <span class="badge badge-latihan">Latihan</span>
                        <span>Laporan Keuangan Kas Himpunan (PDF &amp; Excel)</span>
                    </a>
                </div>
                <div class="resource-row">
                    <a class="resource-link" href="{{ url('/perpus/laporan') }}">
                        <span class="badge badge-tugas">Tugas</span>
                        <span>Laporan Koleksi &amp; Stok Buku E-Perpustakaan</span>
                    </a>
                </div>
            </div>
        </article>

        <article class="meeting">
            <div class="meeting-header">
                <span class="meeting-number">PT 18</span>
                <div>
                    <h2>Version Control (Git &amp; GitHub)</h2>
                    <p class="topic">Praktik alur kerja branch melalui fitur kampus.</p>
                </div>
            </div>
            <div class="items">
                <div class="resource-row">
                    <a class="resource-link" href="{{ url('/klinik/kontak') }}">
                        <span class="badge badge-praktik">Praktik</span>
                        <span>Halaman Kontak Kampus (Git Branching)</span>
                    </a>
                </div>
            </div>
        </article>

        <article class="meeting">
            <div class="meeting-header">
                <span class="meeting-number">PT 19</span>
                <div>
                    <h2>Sistem Keamanan Aplikasi Web</h2>
                    <p class="topic">Mitigasi XSS, parameter binding, dan pencegahan SQL Injection.</p>
                </div>
            </div>
            <div class="items">
                <div class="resource-row">
                    <a class="resource-link" href="{{ url('/lab-keamanan') }}">
                        <span class="badge badge-latihan">Latihan</span>
                        <span>Laboratorium Uji Keamanan Web</span>
                    </a>
                </div>
                <div class="resource-row">
                    <a class="resource-link" href="{{ url('/lab-keamanan') }}">
                        <span class="badge badge-tugas">Tugas</span>
                        <span>Audit &amp; Perbaikan Keamanan Proyek</span>
                    </a>
                </div>
            </div>
        </article>

        <!-- SLOT KARTU PERTEMUAN 20 -->
    </section>

    <footer>Dibuat oleh Mohamad Ilham (07TPLP015) • Mata Kuliah Pemrograman Web II</footer>
</main>
</body>
</html>
