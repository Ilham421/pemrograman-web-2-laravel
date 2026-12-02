<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $mahasiswa = [
            ['nim' => '231011400101', 'nama' => 'Mohamad Ilham', 'jurusan' => 'Teknik Informatika', 'ipk' => 3.78],
            ['nim' => '231011400102', 'nama' => 'Aulia Rahma Putri', 'jurusan' => 'Teknik Informatika', 'ipk' => 3.65],
            ['nim' => '231011400103', 'nama' => 'Dimas Pratama Wijaya', 'jurusan' => 'Teknik Informatika', 'ipk' => 3.54],
            ['nim' => '231011400104', 'nama' => 'Nabila Zahra Khairunnisa', 'jurusan' => 'Sistem Informasi', 'ipk' => 3.88],
            ['nim' => '231011400105', 'nama' => 'Reza Pahlevi Ramadhan', 'jurusan' => 'Teknik Informatika', 'ipk' => 3.42],
            ['nim' => '231011400106', 'nama' => 'Siti Nurhaliza Oktaviani', 'jurusan' => 'Sistem Informasi', 'ipk' => 3.72],
            ['nim' => '231011400107', 'nama' => 'Fajar Nugroho Saputra', 'jurusan' => 'Teknik Informatika', 'ipk' => 3.31],
            ['nim' => '231011400108', 'nama' => 'Dewi Kartika Sari', 'jurusan' => 'Teknik Informatika', 'ipk' => 3.91],
            ['nim' => '231011400109', 'nama' => 'Hendra Gunawan Setiawan', 'jurusan' => 'Sistem Informasi', 'ipk' => 3.58],
            ['nim' => '231011400110', 'nama' => 'Putri Ayu Lestari', 'jurusan' => 'Teknik Informatika', 'ipk' => 3.84],
        ];

        foreach ($mahasiswa as $data) {
            $nim = $data['nim'];
            unset($data['nim']);

            Mahasiswa::updateOrCreate(['nim' => $nim], $data);
        }
    }
}
