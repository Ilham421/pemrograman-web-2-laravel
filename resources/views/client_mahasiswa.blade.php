<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Data Mahasiswa API</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; padding: 36px 18px; background: #eef4ff; color: #172554; font-family: Arial, sans-serif; }
        main { max-width: 1050px; margin: auto; }
        header, .card { padding: 24px; border: 1px solid #dbeafe; border-radius: 16px; background: #fff; box-shadow: 0 12px 32px #1e3a8a0d; }
        header { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 20px; }
        h1, h2 { margin-top: 0; }
        h1 { margin-bottom: 8px; }
        .badge { flex: 0 0 auto; padding: 9px 12px; border-radius: 999px; background: #dcfce7; color: #166534; font-size: 12px; font-weight: 700; }
        .card { margin-bottom: 20px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; align-items: end; }
        label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 700; }
        input { width: 100%; padding: 11px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit; }
        button { padding: 10px 14px; border: 0; border-radius: 8px; background: #2563eb; color: white; font: inherit; font-weight: 700; cursor: pointer; }
        button.danger { background: #dc2626; }
        button:disabled { opacity: .6; cursor: wait; }
        #kotakPesan { display: none; margin-bottom: 18px; padding: 13px 15px; border-radius: 10px; white-space: pre-line; }
        #kotakPesan.success { display: block; background: #dcfce7; color: #166534; }
        #kotakPesan.error { display: block; background: #fee2e2; color: #991b1b; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 12px 10px; border-bottom: 1px solid #e2e8f0; }
        th { color: #475569; font-size: 13px; }
        .actions { white-space: nowrap; }
        .actions button { padding: 8px 10px; }
        .empty { color: #64748b; text-align: center; }
        @media (max-width: 620px) { header { align-items: flex-start; flex-direction: column; } }
    </style>
</head>
<body>
<main>
    <header>
        <div>
            <h1>Portal Data Mahasiswa</h1>
            <p>Konsumen RESTful API mahasiswa kampus.</p>
        </div>
        <span class="badge" id="statusApi">API STATUS: 200 OK</span>
    </header>

    <div id="kotakPesan" role="status" aria-live="polite"></div>

    <section class="card">
        <h2>Tambah Mahasiswa</h2>
        <form id="formMahasiswa">
            <div class="form-grid">
                <div><label for="nim">NIM</label><input id="nim" name="nim" maxlength="20" required></div>
                <div><label for="nama">Nama</label><input id="nama" name="nama" maxlength="100" required></div>
                <div><label for="jurusan">Jurusan</label><input id="jurusan" name="jurusan" maxlength="100" required></div>
                <div><label for="ipk">IPK</label><input id="ipk" name="ipk" type="number" min="0" max="4" step="0.01" required></div>
                <button type="submit">Simpan Mahasiswa</button>
            </div>
        </form>
    </section>

    <section class="card">
        <h2>Daftar Mahasiswa</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>NIM</th><th>Nama</th><th>Jurusan</th><th>IPK</th><th>Aksi</th></tr></thead>
                <tbody id="daftarMahasiswa"><tr><td class="empty" colspan="5">Memuat data...</td></tr></tbody>
            </table>
        </div>
    </section>
</main>
<script>
    const apiMahasiswa = '/api/mahasiswa';
    const daftarMahasiswa = document.getElementById('daftarMahasiswa');
    const kotakPesan = document.getElementById('kotakPesan');
    const statusApi = document.getElementById('statusApi');

    function tampilkanPesan(pesan, tipe) {
        kotakPesan.textContent = pesan;
        kotakPesan.className = tipe;
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (character) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[character]);
    }

    function formatErrors(errors) {
        return Object.values(errors || {}).flat().join('\n');
    }

    async function muatMahasiswa() {
        try {
            const response = await fetch(apiMahasiswa, { headers: { Accept: 'application/json' } });
            const result = await response.json();
            statusApi.textContent = `API STATUS: ${response.status} ${response.ok ? 'OK' : 'ERROR'}`;
            if (!response.ok) throw new Error(result.pesan || 'Gagal memuat data mahasiswa.');

            if (!result.data.length) {
                daftarMahasiswa.innerHTML = '<tr><td class="empty" colspan="5">Belum ada data mahasiswa.</td></tr>';
                return;
            }

            daftarMahasiswa.innerHTML = result.data.map((mahasiswa) => `
                <tr>
                    <td>${escapeHtml(mahasiswa.nim)}</td>
                    <td>${escapeHtml(mahasiswa.nama)}</td>
                    <td>${escapeHtml(mahasiswa.jurusan)}</td>
                    <td>${escapeHtml(mahasiswa.ipk)}</td>
                    <td class="actions"><button class="danger" type="button" data-hapus="${escapeHtml(mahasiswa.id)}">Hapus</button></td>
                </tr>`).join('');
        } catch (error) {
            statusApi.textContent = 'API STATUS: ERROR';
            tampilkanPesan(error.message, 'error');
        }
    }

    document.getElementById('formMahasiswa').addEventListener('submit', async (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        const data = Object.fromEntries(new FormData(form).entries());
        data.ipk = Number(data.ipk);

        try {
            const response = await fetch(apiMahasiswa, {
                method: 'POST',
                headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            const result = await response.json();
            if (!response.ok) throw new Error(formatErrors(result.errors) || result.pesan || 'Gagal menyimpan data mahasiswa.');
            form.reset();
            tampilkanPesan(result.pesan, 'success');
            await muatMahasiswa();
        } catch (error) {
            tampilkanPesan(error.message, 'error');
        }
    });

    daftarMahasiswa.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-hapus]');
        if (!button || !confirm('Hapus data mahasiswa ini?')) return;

        try {
            const response = await fetch(`${apiMahasiswa}/${encodeURIComponent(button.dataset.hapus)}`, {
                method: 'DELETE',
                headers: { Accept: 'application/json' }
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.pesan || 'Gagal menghapus data.');
            tampilkanPesan(result.pesan, 'success');
            await muatMahasiswa();
        } catch (error) {
            tampilkanPesan(error.message, 'error');
        }
    });

    muatMahasiswa();
</script>
</body>
</html>
