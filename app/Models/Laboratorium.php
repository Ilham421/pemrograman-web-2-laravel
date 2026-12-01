<?php

namespace App\Models;

class Laboratorium
{
    private static array $daftar_lab = [
        [
            'kode_lab' => 'LAB-KOM-01',
            'nama_lab' => 'Laboratorium Komputer Dasar',
            'penanggung_jawab' => 'Budi Santoso, S.Kom., M.Kom.',
            'kapasitas_pc' => 30,
            'status' => 'Tersedia',
            'fasilitas' => ['30 unit PC', 'Proyektor', 'Papan tulis'],
        ],
        [
            'kode_lab' => 'LAB-KOM-02',
            'nama_lab' => 'Laboratorium Pemrograman',
            'penanggung_jawab' => 'Siti Rahmawati, S.Kom., M.T.',
            'kapasitas_pc' => 28,
            'status' => 'Tersedia',
            'fasilitas' => ['28 unit PC', 'Proyektor', 'Internet berkecepatan tinggi'],
        ],
        [
            'kode_lab' => 'LAB-KOM-03',
            'nama_lab' => 'Laboratorium Jaringan Komputer',
            'penanggung_jawab' => 'Agus Pratama, S.T., M.Eng.',
            'kapasitas_pc' => 24,
            'status' => 'Sedang Maintenance',
            'fasilitas' => ['24 unit PC', 'Router dan switch', 'Perangkat jaringan'],
        ],
        [
            'kode_lab' => 'LAB-KOM-04',
            'nama_lab' => 'Laboratorium Multimedia',
            'penanggung_jawab' => 'Dewi Anggraini, S.Kom., M.Kom.',
            'kapasitas_pc' => 25,
            'status' => 'Tersedia',
            'fasilitas' => ['25 unit PC grafis', 'Tablet gambar', 'Proyektor'],
        ],
        [
            'kode_lab' => 'LAB-KOM-05',
            'nama_lab' => 'Laboratorium Keamanan Siber',
            'penanggung_jawab' => 'Rizky Hidayat, S.Kom., M.Cs.',
            'kapasitas_pc' => 20,
            'status' => 'Sedang Maintenance',
            'fasilitas' => ['20 unit PC', 'Firewall perangkat keras', 'Perangkat simulasi jaringan'],
        ],
    ];

    public static function ambilSemuaLab(): array
    {
        return self::$daftar_lab;
    }

    public static function cariKodeLab(string $kode): ?array
    {
        foreach (self::$daftar_lab as $lab) {
            if (strcasecmp($lab['kode_lab'], $kode) === 0) {
                return $lab;
            }
        }

        return null;
    }

    public static function filterBerdasarkanStatus(string $status): array
    {
        return array_values(array_filter(
            self::$daftar_lab,
            fn (array $lab): bool => strcasecmp($lab['status'], $status) === 0
        ));
    }
}
