<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use Illuminate\Contracts\View\View;

class MataKuliahController extends Controller
{
    public function index(): View
    {
        $daftar_matkul = MataKuliah::semuaData();
        $total_sks = array_sum(array_column($daftar_matkul, 'sks'));

        return view('matakuliah_index', compact('daftar_matkul', 'total_sks'));
    }

    public function detail(string $kode): View
    {
        $matkul = MataKuliah::cariKode($kode);

        if ($matkul === null) {
            abort(404);
        }

        return view('matakuliah_detail', compact('matkul'));
    }
}
