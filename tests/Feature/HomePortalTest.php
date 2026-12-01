<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePortalTest extends TestCase
{
    public function test_home_portal_shows_course_identity_and_meeting_cards(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('PORTAL PRAKTIKUM LARAVEL')
            ->assertSee('Pemrograman Web II — Kumpulan Latihan & Tugas')
            ->assertSee('Mohamad Ilham')
            ->assertSee('07TPLP015')
            ->assertSee('PT 13')
            ->assertSee('PT 14')
            ->assertSee('PT 15')
            ->assertSee('PT 16')
            ->assertSee('PT 18')
            ->assertSee('PT 19')
            ->assertSee('SLOT KARTU PERTEMUAN 20')
            ->assertSee('Dibuat oleh Mohamad Ilham (07TPLP015)');

        foreach ([
            '/matakuliah',
            '/laboratorium',
            '/lab-keamanan',
            '/login',
            '/perpus/login',
            '/client-mahasiswa',
            '/api/mahasiswa',
            '/perpus/katalog-api',
            '/api/buku',
            '/uji-nilai',
            '/perpus/katalog',
            '/klinik/kontak',
        ] as $path) {
            $response->assertSee(url($path), false);
        }
    }
}
