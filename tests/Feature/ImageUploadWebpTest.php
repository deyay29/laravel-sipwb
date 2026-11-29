<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\User;
use App\Support\ImageUpload;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageUploadWebpTest extends TestCase
{
    use RefreshDatabase;

    public function test_gambar_besar_dikompres_ke_webp_dan_diresize_proporsional(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('pemandangan.jpg', 2400, 1200);
        $path = ImageUpload::storeAsWebp($file, 'wisata');

        $this->assertStringStartsWith('wisata/', $path);
        $this->assertStringEndsWith('.webp', $path);
        Storage::disk('public')->assertExists($path);

        $bytes = Storage::disk('public')->get($path);
        $info = getimagesizefromstring($bytes);

        $this->assertIsArray($info);
        $this->assertSame(IMAGETYPE_WEBP, $info[2]);
        $this->assertSame(1600, $info[0]);
        $this->assertSame(800, $info[1]);
    }

    public function test_gambar_kecil_tidak_diperbesar_dan_tetap_menjadi_webp(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('ikon.png', 400, 300);
        $path = ImageUpload::storeAsWebp($file, 'galeri');

        $this->assertStringEndsWith('.webp', $path);
        Storage::disk('public')->assertExists($path);

        $info = getimagesizefromstring(Storage::disk('public')->get($path));

        $this->assertIsArray($info);
        $this->assertSame(IMAGETYPE_WEBP, $info[2]);
        $this->assertSame(400, $info[0]);
        $this->assertSame(300, $info[1]);
    }

    public function test_upload_berita_dan_galeri_otomatis_tersimpan_sebagai_webp(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.berita.store'), [
            'judul' => 'Berita Uji WebP',
            'kategori' => 'Wisata',
            'isi' => 'Konten berita dengan gambar terkompres WebP.',
            'gambar' => UploadedFile::fake()->image('berita.png', 1800, 900),
        ])->assertRedirect(route('admin.berita.index'));

        $berita = Berita::where('judul', 'Berita Uji WebP')->firstOrFail();
        $this->assertStringEndsWith('.webp', (string) $berita->gambar);
        Storage::disk('public')->assertExists($berita->gambar);

        $this->actingAs($admin)->post(route('admin.galeri.store'), [
            'judul' => 'Galeri Uji WebP',
            'kategori_objek' => 'Wisata',
            'file_gambar' => UploadedFile::fake()->image('galeri.jpg', 2000, 1000),
        ])->assertRedirect(route('admin.galeri.index'));

        $galeri = Galeri::where('judul', 'Galeri Uji WebP')->firstOrFail();
        $this->assertStringEndsWith('.webp', (string) $galeri->file_gambar);
        Storage::disk('public')->assertExists($galeri->file_gambar);
    }

    public function test_upload_foto_profil_admin_terkompres_webp_maksimal_512px(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.profile.photo'), [
            'photo' => UploadedFile::fake()->image('avatar.jpg', 1000, 1000),
        ])->assertRedirect();

        $admin->refresh();
        $this->assertStringStartsWith('profile/', (string) $admin->photo);
        $this->assertStringEndsWith('.webp', (string) $admin->photo);
        Storage::disk('public')->assertExists($admin->photo);

        $info = getimagesizefromstring(Storage::disk('public')->get($admin->photo));
        $this->assertSame(IMAGETYPE_WEBP, $info[2]);
        $this->assertSame(512, $info[0]);
        $this->assertSame(512, $info[1]);
    }
}
