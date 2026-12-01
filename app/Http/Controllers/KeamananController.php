<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Komentar;
use Illuminate\Http\Request;

class KeamananController extends Controller
{
    public function index(Request $request)
    {
        if (Anggota::count() === 0) {
            $dataAwal = [
                [
                    'kode_anggota' => 'AGT-001',
                    'nama' => 'Rizky Pratama',
                    'email' => 'rizky@kampus.ac.id',
                    'status' => 'Aktif',
                ],
                [
                    'kode_anggota' => 'AGT-002',
                    'nama' => 'Siti Nabila',
                    'email' => 'siti@kampus.ac.id',
                    'status' => 'Aktif',
                ],
                [
                    'kode_anggota' => 'AGT-003',
                    'nama' => 'Budi Hartono',
                    'email' => 'budi@kampus.ac.id',
                    'status' => 'Aktif',
                ],
            ];

            foreach ($dataAwal as $anggota) {
                Anggota::firstOrCreate(
                    ['kode_anggota' => $anggota['kode_anggota']],
                    $anggota,
                );
            }
        }

        $kolomDiizinkan = ['kode_anggota', 'nama'];
        $sortInput = $request->query('sort', 'kode_anggota');
        $sort = \is_string($sortInput) && \in_array($sortInput, $kolomDiizinkan, true)
            ? $sortInput
            : 'kode_anggota';
        $keywordInput = $request->query('q');
        $keyword = \is_string($keywordInput) ? trim($keywordInput) : '';

        $query = Anggota::query();

        if ($keyword !== '') {
            $polaPencarian = '%'.$keyword.'%';
            $query->where(function ($subQuery) use ($polaPencarian) {
                $subQuery->where('kode_anggota', 'like', $polaPencarian)
                    ->orWhere('nama', 'like', $polaPencarian);
            });
        }

        $anggota = $query->orderBy($sort, 'asc')->get();
        $komentar = Komentar::latest()->get();

        return view('keamanan_lab', [
            'anggota' => $anggota,
            'komentar' => $komentar,
            'keyword' => $keyword,
            'sort' => $sort,
        ]);
    }

    public function simpanKomentar(Request $request)
    {
        $validated = $request->validate([
            'pengirim' => 'required|string|max:60',
            'isi_komentar' => 'required|string|max:300',
        ]);

        Komentar::create($validated);

        return redirect('/lab-keamanan')
            ->with('sukses', 'Komentar berhasil disimpan dan ditampilkan aman dengan Blade Escaping!');
    }
}
