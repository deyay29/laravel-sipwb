<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Kuliner;
use App\Models\Sejarah;
use App\Models\Wisata;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_pencarian_menampilkan_prompt_tanpa_kata_kunci(): void
    {
        $this->get(route('public.search'))
            ->assertOk()
            ->assertSee('Mulai dengan kata kunci')
            ->assertSee('Cari wisata, kuliner, berita, sejarah, atau galeri...')
            ->assertSee('data-live-url="'.route('public.search.live').'"', false);
    }

    public function test_pencarian_menemukan_hasil_di_lima_modul(): void
    {
        Wisata::factory()->create(['nama_wisata' => 'Lentera Wisata']);
        Kuliner::factory()->create(['nama_kuliner' => 'Lentera Kuliner']);
        Berita::factory()->create(['judul' => 'Lentera Berita']);
        Sejarah::factory()->create(['judul_topik' => 'Lentera Sejarah']);
        Galeri::factory()->create(['judul' => 'Lentera Galeri']);

        $this->get(route('public.search', ['q' => 'Lentera']))
            ->assertOk()
            ->assertSee('Lentera Wisata')
            ->assertSee('Lentera Kuliner')
            ->assertSee('Lentera Berita')
            ->assertSee('Lentera Sejarah')
            ->assertSee('Lentera Galeri');
    }

    public function test_pencarian_tidak_menampilkan_kuliner_nonaktif(): void
    {
        Kuliner::factory()->create(['nama_kuliner' => 'Lentera Aktif']);
        Kuliner::factory()->nonaktif()->create(['nama_kuliner' => 'Lentera Nonaktif']);

        $this->get(route('public.search', ['q' => 'Lentera']))
            ->assertOk()
            ->assertSee('Lentera Aktif')
            ->assertDontSee('Lentera Nonaktif');
    }

    public function test_filter_modul_hanya_menampilkan_kategori_terpilih(): void
    {
        Wisata::factory()->create(['nama_wisata' => 'Lentera Wisata']);
        Berita::factory()->create(['judul' => 'Lentera Berita']);

        $this->get(route('public.search', ['q' => 'Lentera', 'modul' => 'berita']))
            ->assertOk()
            ->assertSee('Lentera Berita')
            ->assertDontSee('Lentera Wisata')
            ->assertSee('Hanya menampilkan kategori Berita.');
    }

    public function test_modul_tidak_valid_dianggap_semua(): void
    {
        $this->get(route('public.search', ['q' => 'Lentera', 'modul' => 'tidak-ada']))
            ->assertOk()
            ->assertSee('Menampilkan hingga 6 hasil per kategori.');
    }

    public function test_endpoint_live_mengembalikan_fragmen_hasil_tanpa_layout(): void
    {
        Wisata::factory()->create(['nama_wisata' => 'Lentera Live']);

        $this->get(route('public.search.live', ['q' => 'Lentera Live']))
            ->assertOk()
            ->assertSee('Lentera Live')
            ->assertDontSee('<html', false)
            ->assertDontSee('data-search-form');
    }

    public function test_saran_pencarian_mengembalikan_json_terbatas(): void
    {
        Wisata::factory()->create(['nama_wisata' => 'Lentera Satu']);
        Wisata::factory()->create(['nama_wisata' => 'Lentera Dua']);
        Wisata::factory()->create(['nama_wisata' => 'Lentera Tiga']);

        $this->getJson(route('public.search.suggest', ['q' => 'Lentera']))
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(2, 'items')
            ->assertJsonFragment(['modul' => 'wisata']);
    }

    public function test_saran_dengan_kata_kunci_kosong_mengembalikan_array_kosong(): void
    {
        $this->getJson(route('public.search.suggest', ['q' => '']))
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(0, 'items');
    }

    public function test_form_pencarian_navbar_mengarah_ke_halaman_cari(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-search-action="'.route('public.search').'"', false)
            ->assertSee('data-suggest-url="'.route('public.search.suggest').'"', false);
    }
}
