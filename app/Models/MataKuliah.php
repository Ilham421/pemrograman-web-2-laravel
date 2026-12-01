<?php

namespace App\Models;

class MataKuliah
{
    private static array $daftar_matkul = [
        [
            'kode' => 'IF201',
            'nama' => 'Pemrograman Web Lanjut',
            'sks'       => 4,
            'semester' => 4,
            'kategori' => 'Wajib',
            'dosen' => 'Septa, S.Kom., M.Kom.',
            'deskripsi' => 'Mempelajari konsep arsitektur MVC, penggunaan framework Laravel, pembuatan RESTful API, serta integrasi basis data modern.',
        ],
        [
            'kode' => 'IF202',
            'nama' => 'Kecerdasan Buatan',
            'sks' => 3,
            'semester' => 4,
            'kategori' => 'Wajib',
            'dosen' => 'Dr. Rina Kusuma, S.Kom., M.Kom.',
            'deskripsi' => 'Membahas konsep dasar kecerdasan buatan, representasi pengetahuan, pencarian, dan pembelajaran mesin.',
        ],
        [
            'kode' => 'IF203',
            'nama' => 'Interaksi Manusia dan Komputer',
            'sks' => 3,
            'semester' => 4,
            'kategori' => 'Wajib',
            'dosen' => 'Budi Santoso, S.Kom., M.T.',
            'deskripsi' => 'Mempelajari prinsip desain antarmuka, pengalaman pengguna, prototyping, serta evaluasi kegunaan aplikasi.',
        ],
        [
            'kode' => 'IF204',
            'nama' => 'Pengembangan Aplikasi Mobile',
            'sks' => 3,
            'semester' => 5,
            'kategori' => 'Peminatan',
            'dosen' => 'Dewi Anggraini, S.Kom., M.Kom.',
            'deskripsi' => 'Membahas perancangan dan pengembangan aplikasi mobile, integrasi layanan, serta pengujian aplikasi.',
        ],
    ];

    public static function semuaData(): array
    {
        return self::$daftar_matkul;
    }

    public static function cariKode(string $kode): ?array
    {
        foreach (self::$daftar_matkul as $matkul) {
            if (strcasecmp($matkul['kode'], $kode) === 0) {
                return $matkul;
            }
        }

        return null;
    }
}
