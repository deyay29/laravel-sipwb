<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_profil_admin_menampilkan_data_admin(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee('Profil Admin')
            ->assertSee($admin->name)
            ->assertSee($admin->email)
            ->assertSee('Ubah Kata Sandi');
    }

    public function test_admin_bisa_mengubah_nama_dan_email(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => 'Admin Utama',
                'email' => 'admin.utama@example.test',
            ])
            ->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHas('success');

        $admin->refresh();

        $this->assertSame('Admin Utama', $admin->name);
        $this->assertSame('admin.utama@example.test', $admin->email);
    }

    public function test_admin_bisa_mengubah_kata_sandi(): void
    {
        $admin = $this->admin();
        $passwordLama = $admin->password;

        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => $admin->name,
                'email' => $admin->email,
                'current_password' => 'password',
                'password' => 'kata-sandi-baru',
                'password_confirmation' => 'kata-sandi-baru',
            ])
            ->assertRedirect(route('admin.profile.edit'));

        $admin->refresh();

        $this->assertTrue(Hash::check('kata-sandi-baru', $admin->password));
        $this->assertNotSame($passwordLama, $admin->password);
    }

    public function test_ubah_kata_sandi_ditolak_tanpa_kata_sandi_saat_ini(): void
    {
        $admin = $this->admin();
        $passwordLama = $admin->password;

        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => $admin->name,
                'email' => $admin->email,
                'password' => 'kata-sandi-baru',
                'password_confirmation' => 'kata-sandi-baru',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertSame($passwordLama, $admin->fresh()->password);
    }

    public function test_admin_bisa_mengunggah_foto_profil(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => $admin->name,
                'email' => $admin->email,
                'photo' => UploadedFile::fake()->image('profil.jpg'),
            ])
            ->assertRedirect(route('admin.profile.edit'));

        $admin->refresh();

        $this->assertNotNull($admin->photo);
        $this->assertStringStartsWith('profile/', $admin->photo);
        Storage::disk('public')->assertExists($admin->photo);
    }

    public function test_foto_profil_bisa_diunggah_lewat_endpoint_navbar(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.profile.photo'), [
                'photo' => UploadedFile::fake()->image('avatar.jpg'),
            ])
            ->assertRedirect();

        $admin->refresh();

        $this->assertStringStartsWith('profile/', $admin->photo);
        Storage::disk('public')->assertExists($admin->photo);
    }

    public function test_foto_profil_lama_dihapus_saat_diganti(): void
    {
        Storage::fake('public');

        $admin = $this->admin();
        $fotoLama = UploadedFile::fake()->image('lama.jpg')->store('profile', 'public');
        $admin->forceFill(['photo' => $fotoLama])->save();

        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => $admin->name,
                'email' => $admin->email,
                'photo' => UploadedFile::fake()->image('baru.png'),
            ])
            ->assertRedirect(route('admin.profile.edit'));

        $admin->refresh();

        $this->assertNotSame($fotoLama, $admin->photo);
        Storage::disk('public')->assertMissing($fotoLama);
        Storage::disk('public')->assertExists($admin->photo);
    }

    public function test_email_yang_sudah_dipakai_admin_lain_ditolak(): void
    {
        $admin = $this->admin();
        $adminLain = User::factory()->create(['email' => 'lain@example.test']);

        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => $admin->name,
                'email' => $adminLain->email,
            ])
            ->assertSessionHasErrors('email');

        $this->assertNotSame($adminLain->email, $admin->fresh()->email);
    }

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }
}
