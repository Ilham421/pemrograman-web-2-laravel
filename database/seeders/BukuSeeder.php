<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $buku = [
            ['kode_buku' => 'BK-001', 'judul_buku' => 'Clean Code: A Handbook of Agile Software Craftsmanship', 'penulis' => 'Robert C. Martin', 'stok' => 8],
            ['kode_buku' => 'BK-002', 'judul_buku' => 'Algoritma dan Pemrograman dalam Bahasa Pascal, C, dan C++', 'penulis' => 'Rinaldi Munir', 'stok' => 12],
            ['kode_buku' => 'BK-003', 'judul_buku' => 'Rekayasa Perangkat Lunak Terstruktur dan Berorientasi Objek', 'penulis' => 'Rosa A.S. & M. Shalahuddin', 'stok' => 10],
            ['kode_buku' => 'BK-004', 'judul_buku' => 'Laravel: Up & Running (3rd Edition)', 'penulis' => 'Matt Stauffer', 'stok' => 6],
            ['kode_buku' => 'BK-005', 'judul_buku' => 'Basis Data (Edisi Revisi)', 'penulis' => 'Fathansyah', 'stok' => 0],
            ['kode_buku' => 'BK-006', 'judul_buku' => 'Designing Data-Intensive Applications', 'penulis' => 'Martin Kleppmann', 'stok' => 5],
            ['kode_buku' => 'BK-007', 'judul_buku' => 'Jaringan Komputer (Edisi Kelima)', 'penulis' => 'Andrew S. Tanenbaum', 'stok' => 7],
            ['kode_buku' => 'BK-008', 'judul_buku' => 'Artificial Intelligence: A Modern Approach', 'penulis' => 'Stuart Russell & Peter Norvig', 'stok' => 4],
            ['kode_buku' => 'BK-009', 'judul_buku' => 'Introduction to Algorithms (CLRS)', 'penulis' => 'Thomas H. Cormen', 'stok' => 0],
            ['kode_buku' => 'BK-010', 'judul_buku' => 'Sistem Operasi: Konsep dan Implementasi', 'penulis' => 'Abraham Silberschatz', 'stok' => 9],
        ];

        foreach ($buku as $data) {
            $kodeBuku = $data['kode_buku'];
            unset($data['kode_buku']);

            Buku::updateOrCreate(['kode_buku' => $kodeBuku], $data);
        }
    }
}
