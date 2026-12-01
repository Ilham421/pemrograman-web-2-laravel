<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Komentar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeamananLabTest extends TestCase
{
    use RefreshDatabase;

    public function test_keamanan_lab_seeds_members_and_renders_search_form(): void
    {
        $this->get('/lab-keamanan')
            ->assertOk()
            ->assertSee('Laboratorium Pengujian Keamanan Web Laravel')
            ->assertSee('Rizky Pratama')
            ->assertSee('Siti Nabila')
            ->assertSee('Budi Hartono')
            ->assertSee('name="q"', false)
            ->assertSee('name="sort"', false)
            ->assertSee('name="_token"', false);

        $this->assertSame(3, Anggota::count());
    }

    public function test_sql_injection_payload_is_searched_as_literal_text(): void
    {
        $this->get('/lab-keamanan?q='.urlencode("' OR '1'='1"))
            ->assertOk()
            ->assertSee('Data tidak ditemukan (Payload SQLi berhasil ditangkal).')
            ->assertDontSee('Rizky Pratama');
    }

    public function test_invalid_sort_column_falls_back_to_whitelisted_default(): void
    {
        $this->get('/lab-keamanan?sort='.urlencode('nama desc; DROP TABLE anggotas'))
            ->assertOk()
            ->assertSeeInOrder(['AGT-001', 'AGT-002', 'AGT-003']);

        $this->assertSame(3, Anggota::count());
    }

    public function test_comment_is_validated_saved_and_rendered_with_html_escaping(): void
    {
        $payload = "<script>alert('XSS')</script>";

        $this->post('/lab-keamanan/komentar', [
            'pengirim' => '<b>Penguji</b>',
            'isi_komentar' => $payload,
        ])->assertRedirect('/lab-keamanan')
            ->assertSessionHas('sukses');

        $response = $this->get('/lab-keamanan')
            ->assertOk()
            ->assertSee('Komentar berhasil disimpan dan ditampilkan aman dengan Blade Escaping!');

        $content = $response->getContent();
        $this->assertStringContainsString(
            '<p>&lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;</p>',
            $content,
        );
        $this->assertStringNotContainsString('<p>'.$payload.'</p>', $content);

        $this->assertSame(1, Komentar::count());
    }

    public function test_comment_rejects_input_over_server_limits(): void
    {
        $this->from('/lab-keamanan')
            ->post('/lab-keamanan/komentar', [
                'pengirim' => str_repeat('a', 61),
                'isi_komentar' => str_repeat('b', 301),
            ])
            ->assertRedirect('/lab-keamanan')
            ->assertSessionHasErrors(['pengirim', 'isi_komentar']);

        $this->assertSame(0, Komentar::count());
    }
}
