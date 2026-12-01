<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = ['nim', 'nama', 'jurusan', 'ipk'];

    private static $data_mahasiswa = [
        [
            'nim'   => '231011403251',
            'nama'  => 'Mohamad Ilham',
            'prodi' => 'Teknik Informatika',
            'ipk'   => 3.85
        ],
        [
            'nim'   => '23101142414',
            'nama'  => 'Siti Maemunah',
            'prodi' => 'Teknik Informatika',
            'ipk'   => 3.92
        ],
    ];

    public static function ambilSemua() {
        return self::$data_mahasiswa;
    }

    public static function cariBerdasarkanNim($nim) {
        foreach (self::$data_mahasiswa as $mhs) {
            if ($mhs['nim'] === $nim) {
                return $mhs;
            }
        }
        return null;
    }
}
