<?php

namespace Tests\Feature;

use Tests\TestCase;

class LaboratoriumTest extends TestCase
{
    public function test_index_displays_all_labs_and_total_pc_capacity(): void
    {
        $this->get('/laboratorium')
            ->assertOk()
            ->assertSee('5 laboratorium')
            ->assertSee('127 unit PC')
            ->assertSee('LAB-KOM-01')
            ->assertSee('Maintenance');
    }

    public function test_detail_displays_lab_information_and_facilities(): void
    {
        $this->get('/laboratorium/detail/LAB-KOM-01')
            ->assertOk()
            ->assertSee('Laboratorium Komputer Dasar')
            ->assertSee('Budi Santoso')
            ->assertSee('Proyektor');
    }

    public function test_detail_returns_not_found_for_unknown_lab_code(): void
    {
        $this->get('/laboratorium/detail/LAB-KOM-99')
            ->assertNotFound();
    }

    public function test_status_route_filters_labs_and_sums_displayed_pc_capacity(): void
    {
        $this->get('/laboratorium/status/Sedang-Maintenance')
            ->assertOk()
            ->assertSee('2 laboratorium')
            ->assertSee('44 unit PC')
            ->assertSee('LAB-KOM-03')
            ->assertDontSee('LAB-KOM-01');
    }

    public function test_status_route_defaults_to_available_labs(): void
    {
        $this->get('/laboratorium/status')
            ->assertOk()
            ->assertSee('3 laboratorium')
            ->assertSee('83 unit PC')
            ->assertSee('LAB-KOM-02')
            ->assertDontSee('LAB-KOM-03');
    }
}
