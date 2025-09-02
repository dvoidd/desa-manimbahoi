<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/profil-desa', [PageController::class, 'profilDesa'])->name('profil.desa');
Route::get('/sejarah', [PageController::class, 'sejarah'])->name('profil.sejarah');
Route::get('/struktur-desa', [PageController::class, 'strukturDesa'])->name('profil.struktur');
Route::get('/wisata', [PageController::class, 'wisata'])->name('wisata');
Route::get('/berita', [PageController::class, 'berita'])->name('berita');
Route::get('/umkm', [PageController::class, 'umkm'])->name('umkm');
Route::get('/infografis', [PageController::class, 'infografis'])->name('informasi.infografis');
Route::get('/ebook-desa', [PageController::class, 'ebook'])->name('informasi.ebook');
Route::get('/anggaran', [PageController::class, 'anggaran'])->name('informasi.anggaran');
Route::get('/layanan-surat', [PageController::class, 'layananSurat'])->name('layanan.surat');
Route::get('/kritik-saran', [PageController::class, 'kritikSaran'])->name('layanan.kritik-saran');
