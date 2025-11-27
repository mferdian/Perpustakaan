<?php

use App\Http\Controllers\Admin\AdminBukuController;
use App\Http\Controllers\Admin\AdminPeminjamanController;
use App\Http\Controllers\Admin\AdminPengembalianController;
use App\Http\Controllers\Admin\AuthAdminController;
use App\Http\Controllers\Peminjam\AuthPeminjamController;
use App\Http\Controllers\Peminjam\BukuController;
use App\Http\Controllers\Peminjam\PeminjamanController;
use App\Http\Controllers\Peminjam\ProfilePeminjamController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

Route::prefix('peminjam')->name('peminjam.')->group(function () {

    // Auth
    Route::get('/register', [AuthPeminjamController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthPeminjamController::class, 'register']);

    Route::get('/login', [AuthPeminjamController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthPeminjamController::class, 'login']);

    Route::post('/logout', [AuthPeminjamController::class, 'logout'])->name('logout');

    // Protected
    Route::middleware(['peminjam'])->group(function () {

        Route::get('/dashboard', function () {
            return view('peminjam.dashboard');
        })->name('dashboard');

        // Buku
        Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
        Route::get('/buku/{id}', [BukuController::class, 'show'])->name('buku.show');

        // Peminjaman (resource sudah otomatis punya name)
        Route::resource('peminjaman', PeminjamanController::class);

        Route::get('/profile', [ProfilePeminjamController::class, 'show'])->name('profile.show');
    });
});

Route::prefix('admin')->name('admin.')->group(function () {

    // Auth
    Route::get('/login', [AuthAdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthAdminController::class, 'login']);

    Route::post('/logout', [AuthAdminController::class, 'logout'])->name('logout');

    // Protected
    Route::middleware(['admin'])->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Peminjaman Management
        Route::get('/peminjaman', [AdminPeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/{id}', [AdminPeminjamanController::class, 'show'])->name('peminjaman.show');
        Route::post('/peminjaman/{id}/approve', [AdminPeminjamanController::class, 'approve'])->name('peminjaman.approve');
        Route::delete('/peminjaman/{id}/reject', [AdminPeminjamanController::class, 'reject'])->name('peminjaman.reject');
        Route::delete('/peminjaman/{idPeminjaman}/buku/{idBuku}', [AdminPeminjamanController::class, 'removeBook'])->name('peminjaman.remove-book');

        // Pengembalian Management
        Route::get('/pengembalian', [AdminPengembalianController::class, 'index'])->name('pengembalian.index');
        Route::get('/pengembalian/history', [AdminPengembalianController::class, 'history'])->name('pengembalian.history');
        Route::post('/pengembalian/{id}/complete', [AdminPengembalianController::class, 'complete'])->name('pengembalian.complete');

        // Buku Management
        // Buku Management
        Route::get('/buku', [AdminBukuController::class, 'index'])->name('buku.index'); // <- ini yang hilang
        Route::get('/buku/create', [AdminBukuController::class, 'create'])->name('buku.create');
        Route::post('/buku', [AdminBukuController::class, 'store'])->name('buku.store');
        Route::get('/buku/{id}', [AdminBukuController::class, 'show'])->name('buku.show');
        Route::get('/buku/{id}/edit', [AdminBukuController::class, 'edit'])->name('buku.edit');
        Route::put('/buku/{id}', [AdminBukuController::class, 'update'])->name('buku.update');
        Route::delete('/buku/{id}', [AdminBukuController::class, 'destroy'])->name('buku.destroy');
    });
});
