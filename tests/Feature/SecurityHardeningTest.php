<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\ContactMessage;
use App\Models\User;
use App\Support\MapEmbed;
use App\Support\Media;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_respons_memiliki_security_headers(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy');
    }

    public function test_login_dibatasi_rate_limiting(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->withSession(['login_captcha_code' => '1234'])
                ->post(route('login.store'), [
                    'email' => 'admin@bandung.go.id',
                    'password' => 'salah',
                    'captcha' => '1234',
                ]);
        }

        $this->withSession(['login_captcha_code' => '1234'])
            ->post(route('login.store'), [
                'email' => 'admin@bandung.go.id',
                'password' => 'salah',
                'captcha' => '1234',
            ])
            ->assertStatus(429);
    }

    public function test_form_kontak_dibatasi_rate_limiting(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('public.kontak.kirim'), [
                'kategori' => ContactMessage::KATEGORI_SARAN,
                'pesan' => 'Pesan uji rate limit ke-'.$i,
            ])->assertRedirect(route('public.kontak'));
        }

        $this->post(route('public.kontak.kirim'), [
            'kategori' => ContactMessage::KATEGORI_SARAN,
            'pesan' => 'Pesan uji ke-6 harus ditolak',
        ])->assertStatus(429);
    }

    public function test_map_embed_menolak_url_ssrf_dan_host_tidak_diizinkan(): void
    {
        $this->assertNull(MapEmbed::toSafeIframe('http://127.0.0.1:8080/internal?x=goo.gl/maps'));
        $this->assertNull(MapEmbed::toSafeIframe('https://evil.example/maps/embed?pb=123'));
        $this->assertNull(MapEmbed::toSafeIframe('<iframe src="javascript:alert(1)"></iframe>'));
        $this->assertNotNull(MapEmbed::toSafeIframe('https://maps.google.com/?q=-6.9024,107.6188'));
    }

    public function test_media_url_menolak_path_traversal_dan_skema_berbahaya(): void
    {
        $this->assertNull(Media::url('../.env'));
        $this->assertNull(Media::url('..\\..\\.env'));
        $this->assertNull(Media::url('javascript:alert(1)'));
        $this->assertNull(Media::url('data:text/html;base64,PHNjcmlwdD5hbGVydCgxKTwvc2NyaXB0Pg=='));
        $this->assertNull(Media::url('data:image/svg+xml;base64,PHN2Zz4='));
        $this->assertSame(
            'https://example.com/foto.jpg',
            Media::url('https://example.com/foto.jpg')
        );
    }

    public function test_kontak_menolak_url_media_sosial_non_http(): void
    {
        $admin = User::factory()->admin()->create();
        $contact = Contact::instance();

        $this->actingAs($admin)
            ->put(route('admin.contact.update', $contact), [
                'address' => 'Bandung',
                'email' => 'info@bandung.go.id',
                'phone' => '022-123456',
                'facebook' => 'javascript:alert(1)',
                'instagram' => 'data:text/html,test',
            ])
            ->assertSessionHasErrors(['facebook', 'instagram']);
    }

    public function test_berita_menolak_audio_url_non_http(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'judul' => 'Berita Uji',
                'isi' => 'Isi berita uji keamanan.',
                'audio_url' => 'javascript:alert(1)',
            ])
            ->assertSessionHasErrors('audio_url');
    }
}
