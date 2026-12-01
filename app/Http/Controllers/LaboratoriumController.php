<?php

namespace App\Http\Controllers;

use App\Models\Laboratorium;
use Illuminate\Contracts\View\View;

class LaboratoriumController extends Controller
{
    public function index(): View
    {
        $daftar_lab = Laboratorium::ambilSemuaLab();

        return view('lab_index', [
            'daftar_lab' => $daftar_lab,
            'total_pc' => array_sum(array_column($daftar_lab, 'kapasitas_pc')),
            'status_filter' => null,
        ]);
    }

    public function detail(string $kode): View
    {
        $lab = Laboratorium::cariKodeLab($kode);

        if ($lab === null) {
            abort(404);
        }

        return view('lab_detail', compact('lab'));
    }

    public function statusLab(string $status = 'Tersedia'): View
    {
        $daftar_lab = Laboratorium::filterBerdasarkanStatus(str_replace('-', ' ', $status));

        return view('lab_index', [
            'daftar_lab' => $daftar_lab,
            'total_pc' => array_sum(array_column($daftar_lab, 'kapasitas_pc')),
            'status_filter' => str_replace('-', ' ', $status),
        ]);
    }
}
