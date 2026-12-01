<?php

namespace Tests\Feature;

use Tests\TestCase;

class MataKuliahTest extends TestCase
{
    public function test_index_displays_course_count_and_total_credits(): void
    {
        $this->get('/matakuliah')
            ->assertOk()
            ->assertSee('4 mata kuliah')
            ->assertSee('13 SKS')
            ->assertSee('Lihat Silabus');
    }

    public function test_detail_finds_course_code_case_insensitively(): void
    {
        $this->get('/matakuliah/if201')
            ->assertOk()
            ->assertSee('Pemrograman Web Lanjut')
            ->assertSee('Septa, S.Kom., M.Kom.');
    }

    public function test_detail_returns_not_found_for_unknown_course_code(): void
    {
        $this->get('/matakuliah/IF999')
            ->assertNotFound();
    }
}
