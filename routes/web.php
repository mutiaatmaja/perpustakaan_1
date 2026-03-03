<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\KoleksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// Halaman awal redirect berdasarkan status login
Route::get('/', function () {
    if (auth()->check()) {
        $role = auth()->user()->Role;
        if ($role === 'administrator') {
            return redirect()->route('dashboard.admin');
        } else if ($role === 'peminjam') {
            return redirect()->route('dashboard.peminjam');
        } else if ($role === 'petugas') {
            return redirect()->route('dashboard.petugas');
        }
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATION (LOGIN & REGISTER)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Register
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| DASHBOARD BERDASARKAN ROLE
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:administrator'])->group(function () {
    Route::get('/dashboard/admin', [DashboardController::class, 'index'])
        ->name('dashboard.admin');
});

Route::middleware(['auth','role:peminjam'])->group(function () {
    Route::get('/dashboard/peminjam', [DashboardController::class, 'index'])
        ->name('dashboard.peminjam');
});

Route::middleware(['auth','role:petugas'])->group(function () {
    Route::get('/dashboard/petugas', [DashboardController::class, 'index'])
        ->name('dashboard.petugas');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | BUKU
    |--------------------------------------------------------------------------
    */

    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');

    Route::middleware('role:administrator,petugas')->group(function () {
        Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
        Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');
        Route::get('/buku/{buku}/edit', [BukuController::class, 'edit'])->name('buku.edit');
        Route::put('/buku/{buku}', [BukuController::class, 'update'])->name('buku.update');
        Route::delete('/buku/{buku}', [BukuController::class, 'destroy'])->name('buku.destroy');

        Route::resource('kategori', KategoriController::class);
    });

    Route::get('/buku/{buku}', [BukuController::class, 'show'])->name('buku.show');


    /*
    |--------------------------------------------------------------------------
    | PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.show');

    // Admin & Petugas
    Route::middleware('role:administrator,petugas')->group(function () {
        Route::get('/admin/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
        Route::post('/admin/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::post('/peminjaman/{peminjaman}/return', [PeminjamanController::class, 'returnBook'])->name('peminjaman.return');
        Route::delete('/peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
    });

    // Peminjam
    Route::middleware('role:peminjam')->group(function () {
        Route::get('/pinjam/create', [PeminjamanController::class, 'createUser'])->name('peminjaman.create.user');
        Route::post('/pinjam', [PeminjamanController::class, 'storeUser'])->name('peminjaman.store.user');
    });


    /*
    |--------------------------------------------------------------------------
    | KOLEKSI & ULASAN
    |--------------------------------------------------------------------------
    */

    Route::get('/koleksi', [KoleksiController::class, 'index'])->name('koleksi.index');
    Route::post('/koleksi', [KoleksiController::class, 'store'])->name('koleksi.store');
    Route::delete('/koleksi/{koleksi}', [KoleksiController::class, 'destroy'])->name('koleksi.destroy');

    Route::post('/buku/{buku}/ulasan', [KoleksiController::class, 'storeUlasan'])->name('ulasan.store');
    Route::delete('/ulasan/{ulasan}', [KoleksiController::class, 'destroyUlasan'])->name('ulasan.destroy');


    /*
    |--------------------------------------------------------------------------
    | LAPORAN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:administrator,petugas')->prefix('laporan')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/peminjaman', [LaporanController::class, 'peminjaman'])->name('laporan.peminjaman');
        Route::get('/buku', [LaporanController::class, 'buku'])->name('laporan.buku');
        Route::get('/user', [LaporanController::class, 'user'])->name('laporan.user');
        Route::get('/export/peminjaman', [LaporanController::class, 'exportPeminjaman'])->name('laporan.export.peminjaman');
    });


    /*
    |--------------------------------------------------------------------------
    | USER MANAGEMENT
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:administrator')->group(function () {
        Route::resource('users', UserController::class);
    });

});
