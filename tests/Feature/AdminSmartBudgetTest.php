<?php

namespace Tests\Feature;

use App\Models\SmartBudgetPaket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSmartBudgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_kelola_smart_budget_memakai_tombol_lihat_modal_dan_pagination(): void
    {
        $paket = SmartBudgetPaket::factory()->create([
            'nama_paket' => 'Paket Detail',
            'deskripsi' => 'Deskripsi lengkap paket anggaran.',
        ]);

        SmartBudgetPaket::factory()->count(10)->create();

        $html = $this->actingAs($this->admin())
            ->get(route('admin.smart-budget.index'))
            ->assertOk()
            ->assertSee('data-paket-lihat="'.$paket->id_paket.'"', false)
            ->assertSee('id="paket-detail-modal"', false)
            ->assertSee('data-paket-detail="'.$paket->id_paket.'"', false)
            ->assertSee('Deskripsi lengkap paket anggaran.')
            ->assertSee('Navigasi halaman', false)
            ->getContent();

        $this->assertStringNotContainsString('onsubmit="return confirm(', $html);
        $this->assertStringContainsString('data-konfirmasi-hapus=', $html);
    }

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }
}
