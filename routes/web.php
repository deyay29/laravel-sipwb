<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\KulinerController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SejarahController;
use App\Http\Controllers\Admin\SmartBudgetController;
use App\Http\Controllers\Admin\WisataController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\PublicSearchController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicController::class, 'home'])->name('home');

// Metadata untuk crawler: robots.txt dinamis agar Sitemap memakai domain aktual.
Route::get('/robots.txt', [PublicController::class, 'robots'])->name('public.robots');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('public.sitemap');

// Pencarian global (navbar) + saran live + hasil tanpa reload.
Route::get('/cari/saran', [PublicSearchController::class, 'suggest'])
    ->middleware('throttle:60,1')
    ->name('public.search.suggest');
Route::get('/cari/live', [PublicSearchController::class, 'live'])
    ->middleware('throttle:60,1')
    ->name('public.search.live');
Route::get('/cari', [PublicSearchController::class, 'index'])->name('public.search');

Route::get('/kontak', [PublicController::class, 'kontak'])->name('public.kontak');

// Kirim kritik, saran, atau masukan dari halaman Kontak (mode anonim).
Route::post('/kontak/kirim', [PublicController::class, 'kontakKirim'])
    ->middleware('throttle:5,1')
    ->name('public.kontak.kirim');

// Alias lama /profil -> diarahkan ke /kontak.
Route::get('/profil', fn () => redirect()->route('public.kontak'));

Route::get('/wisata', [PublicController::class, 'wisata'])->name('public.wisata');
Route::get('/wisata/{wisata}/quiz', [PublicController::class, 'wisataQuiz'])
    ->middleware('throttle:60,1')
    ->name('public.wisata.quiz');
Route::get('/wisata/{wisata}', [PublicController::class, 'wisataShow'])->name('public.wisata.show');

Route::get('/kuliner', [PublicController::class, 'kuliner'])->name('public.kuliner');
Route::get('/kuliner/{kuliner}', [PublicController::class, 'kulinerShow'])->name('public.kuliner.show');

Route::get('/berita', [PublicController::class, 'berita'])->name('public.berita');
Route::get('/berita/{berita}', [PublicController::class, 'beritaShow'])->name('public.berita.show');
Route::post('/berita/{berita}/reaksi', [PublicController::class, 'beritaReact'])
    ->middleware('throttle:30,1')
    ->name('public.berita.react');

Route::get('/sejarah', [PublicController::class, 'sejarah'])->name('public.sejarah');
Route::get('/sejarah/{topik}', [PublicController::class, 'sejarahShow'])->name('public.sejarah.show');
Route::get('/sejarah/{topik}/bab/{nomorBab}', [PublicController::class, 'sejarahBabDetail'])
    ->whereNumber('nomorBab')
    ->name('public.sejarah.bab');

Route::get('/galeri', [PublicController::class, 'galeriIndex'])->name('public.galeri');
Route::get('/galeri/{galeri}', [PublicController::class, 'galeriShow'])->name('public.galeri.show');
Route::get('/smart-budget', [PublicController::class, 'smartBudgetIndex'])->name('public.smart-budget');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
|
| Hanya admin yang punya akses login. Portal publik tidak memiliki halaman
| login maupun pendaftaran, sehingga hanya ada satu tampilan autentikasi.
|
*/

// Satu-satunya halaman login di aplikasi ini (khusus admin).
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login/captcha', [AuthController::class, 'refreshCaptcha'])
    ->middleware('throttle:20,1')
    ->name('login.captcha');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.store');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');

    Route::resource('wisata', WisataController::class)->except(['show'])->parameters(['wisata' => 'wisata']);
    Route::resource('kuliner', KulinerController::class)->except(['show'])->parameters(['kuliner' => 'kuliner']);
    Route::resource('berita', BeritaController::class)->except(['show'])->parameters(['berita' => 'berita']);
    Route::resource('sejarah', SejarahController::class)->except(['show'])->parameters(['sejarah' => 'sejarah']);
    Route::resource('galeri', GaleriController::class)->except(['show'])->parameters(['galeri' => 'galeri']);
    Route::resource('smart-budget', SmartBudgetController::class)->except(['show'])->parameters(['smart_budget' => 'smartBudget']);

    // Profil kontak: satu baris singleton, jadi hanya index + edit + update.
    Route::get('contact', [ContactController::class, 'index'])->name('contact.index');
    Route::get('contact/{contact}/edit', [ContactController::class, 'edit'])->name('contact.edit');
    Route::put('contact/{contact}', [ContactController::class, 'update'])->name('contact.update');

    // Daftar kritik, saran, atau masukan pengunjung dari halaman publik.
    Route::get('contact/messages', [ContactController::class, 'indexMessages'])->name('contact.messages.index');
    Route::delete('contact/messages/{contactMessage}', [ContactController::class, 'destroyMessage'])->name('contact.messages.destroy');
});
