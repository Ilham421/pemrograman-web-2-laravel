<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku API - E-Perpustakaan</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; padding: 36px 18px; background: #f0fdf7; color: #123b32; font-family: Arial, sans-serif; }
        main { max-width: 1080px; margin: auto; }
        header, .card { padding: 24px; border: 1px solid #d1fae5; border-radius: 16px; background: #fff; box-shadow: 0 12px 32px #064e3b0d; }
        header { margin-bottom: 20px; }
        h1, h2 { margin-top: 0; }
        .subtitle { color: #64748b; }
        .card { margin-bottom: 20px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; align-items: end; }
        label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 700; }
        input { width: 100%; padding: 11px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit; }
        button { padding: 10px 14px; border: 0; border-radius: 8px; background: #059669; color: white; font: inherit; font-weight: 700; cursor: pointer; }
        button.secondary { background: #2563eb; }
        button.danger { background: #dc2626; }
        #pesan { display: none; margin-bottom: 18px; padding: 13px 15px; border-radius: 10px; white-space: pre-line; }
        #pesan.success { display: block; background: #dcfce7; color: #166534; }
        #pesan.error { display: block; background: #fee2e2; color: #991b1b; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 12px 10px; border-bottom: 1px solid #e2e8f0; }
        th { color: #475569; font-size: 13px; }
        .actions { white-space: nowrap; }
        .actions button { margin: 2px; padding: 8px 10px; }
        .empty { color: #64748b; text-align: center; }
    </style>
</head>
<body>
<main>
    <header>
        <h1>Katalog Buku E-Perpustakaan Kampus</h1>
        <p class="subtitle">Kelola koleksi buku melalui RESTful API.</p>
    </header>

    <div id="pesan" role="status" aria-live="polite"></div>

    <section class="card">
        <h2>Tambah Buku</h2>
        <form id="formBuku">
            <div class="form-grid">
                <div><label for="kode_buku">Kode Buku</label><input id="kode_buku" name="kode_buku" required></div>
                <div><label for="judul_buku">Judul Buku</label><input id="judul_buku" name="judul_buku" required></div>
                <div><label for="penulis">Penulis</label><input id="penulis" name="penulis" required></div>
                <div><label for="stok">Stok</label><input id="stok" name="stok" type="number" min="0" step="1" required></div>
                <button type="submit">Simpan Buku</button>
            </div>
        </form>
    </section>

    <section class="card">
        <h2>Daftar Buku</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kode</th><th>Judul Buku</th><th>Penulis</th><th>Stok</th><th>Aksi</th></tr></thead>
                <tbody id="daftarBuku"><tr><td class="empty" colspan="5">Memuat data...</td></tr></tbody>
            </table>
        </div>
    </section>
</main>
<script>
    const apiBuku = '/api/buku';
    const daftarBuku = document.getElementById('daftarBuku');
    const pesan = document.getElementById('pesan');

    function tampilkanPesan(teks, tipe) {
        pesan.textContent = teks;
        pesan.className = tipe;
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (character) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[character]);
    }

    function formatErrors(errors) {
        return Object.values(errors || {}).flat().join('\n');
    }

    async function muatBuku() {
        try {
            const response = await fetch(apiBuku, { headers: { Accept: 'application/json' } });
            const result = await response.json();
            if (!response.ok) throw new Error(result.pesan || 'Gagal memuat data buku.');

            if (!result.data.length) {
                daftarBuku.innerHTML = '<tr><td class="empty" colspan="5">Belum ada data buku.</td></tr>';
                return;
            }

            daftarBuku.innerHTML = result.data.map((buku) => `
                <tr>
                    <td>${escapeHtml(buku.kode_buku)}</td>
                    <td>${escapeHtml(buku.judul_buku)}</td>
                    <td>${escapeHtml(buku.penulis)}</td>
                    <td>${escapeHtml(buku.stok)}</td>
                    <td class="actions">
                        <button class="secondary" type="button" data-edit="${escapeHtml(buku.id)}">Edit</button>
                        <button class="danger" type="button" data-hapus="${escapeHtml(buku.id)}">Hapus</button>
                    </td>
                </tr>`).join('');
        } catch (error) {
            tampilkanPesan(error.message, 'error');
        }
    }

    document.getElementById('formBuku').addEventListener('submit', async (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        const data = Object.fromEntries(new FormData(form).entries());
        data.stok = Number(data.stok);

        try {
            const response = await fetch(apiBuku, {
                method: 'POST',
                headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            const result = await response.json();
            if (!response.ok) throw new Error(formatErrors(result.errors) || result.pesan || 'Gagal menyimpan data buku.');
            form.reset();
            tampilkanPesan(result.pesan, 'success');
            await muatBuku();
        } catch (error) {
            tampilkanPesan(error.message, 'error');
        }
    });

    daftarBuku.addEventListener('click', async (event) => {
        const editButton = event.target.closest('[data-edit]');
        const deleteButton = event.target.closest('[data-hapus]');

        try {
            if (editButton) {
                const row = editButton.closest('tr');
                const current = {
                    kode_buku: row.cells[0].textContent,
                    judul_buku: row.cells[1].textContent,
                    penulis: row.cells[2].textContent,
                    stok: row.cells[3].textContent
                };
                const kode_buku = prompt('Kode buku:', current.kode_buku);
                if (kode_buku === null) return;
                const judul_buku = prompt('Judul buku:', current.judul_buku);
                if (judul_buku === null) return;
                const penulis = prompt('Penulis:', current.penulis);
                if (penulis === null) return;
                const stokInput = prompt('Stok (bilangan bulat >= 0):', current.stok);
                if (stokInput === null) return;

                const response = await fetch(`${apiBuku}/${encodeURIComponent(editButton.dataset.edit)}`, {
                    method: 'PUT',
                    headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify({ kode_buku, judul_buku, penulis, stok: Number(stokInput) })
                });
                const result = await response.json();
                if (!response.ok) throw new Error(formatErrors(result.errors) || result.pesan || 'Gagal memperbarui data buku.');
                tampilkanPesan(result.pesan, 'success');
                await muatBuku();
                return;
            }

            if (deleteButton && confirm('Hapus buku ini dari katalog?')) {
                const response = await fetch(`${apiBuku}/${encodeURIComponent(deleteButton.dataset.hapus)}`, {
                    method: 'DELETE',
                    headers: { Accept: 'application/json' }
                });
                const result = await response.json();
                if (!response.ok) throw new Error(result.pesan || 'Gagal menghapus data buku.');
                tampilkanPesan(result.pesan, 'success');
                await muatBuku();
            }
        } catch (error) {
            tampilkanPesan(error.message, 'error');
        }
    });

    muatBuku();
</script>
</body>
</html>
