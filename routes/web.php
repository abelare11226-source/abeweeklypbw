
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

// ================= HALAMAN UTAMA =================

Route::get('/', function () {
    return view('home', [
        'title' => 'home',
    ]);
});

Route::get('/profile', function () {
    return view('profile', [
        'title' => 'Profile',
        'name' => 'Abelare',
        'nim' => '13242520033',
        'prodi' => 'Teknologi Informasi',
    ]);
});

Route::get('/contact', function () {
    return view('contact', [
        'title' => 'Contact',
    ]);
});

// ================= BERITA =================

Route::get('/berita', [BeritaController::class, 'tampilberita'])
    ->name('berita.index');

Route::get('/berita/{slug}', [BeritaController::class, 'tampilberitatunggal'])
    ->name('berita.show');

// ================= LOGIN & REGISTER =================

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'store'])
        ->name('register.store');
});

// ================= DATA MAHASISWA (KHUSUS ADMIN) =================

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
        ->name('mahasiswa');

    Route::get('/tambahmahasiswa', [MahasiswaController::class, 'tambahmahasiswa'])
        ->name('tambahmahasiswa');

    Route::post('/insertmahasiswa', [MahasiswaController::class, 'insertmahasiswa'])
        ->name('insertmahasiswa');

    Route::get('/tampildata/{id}', [MahasiswaController::class, 'getmahasiswa'])
        ->name('tampildata');

    Route::post('/editmahasiswa/{id}', [MahasiswaController::class, 'editmahasiswa'])
        ->name('editmahasiswa');

    Route::get('/deletedata/{id}', [MahasiswaController::class, 'deletedata'])
        ->name('deletedata');
});

// ================= DASHBOARD (KHUSUS USER) =================

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'role:user'])->name('dashboard');

// ================= LOGOUT =================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
