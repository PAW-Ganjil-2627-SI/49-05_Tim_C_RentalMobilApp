<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArmadaKendaraanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BengkelController;
use App\Http\Controllers\CuacaController;
use App\Http\Controllers\KursController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\PaketRentalController;

// Route Guest (Hanya bisa diakses kalau BELUM login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Rute halaman baru untuk menampilkan daftar wilayah
Route::get('/wilayah', [WilayahController::class, 'index'])->name('wilayah.index');

// Rute halaman cuaca dengan API BMKG
Route::get('/cuaca', [CuacaController::class, 'index'])->name('cuaca.index');

// Rute halaman kurs mata uang dengan API Frankfurter
Route::get('/kurs', [KursController::class, 'index'])->name('kurs.index');

// Rute publik daftar armada kendaraan
Route::get('/daftar-kendaraan', [ArmadaKendaraanController::class, 'daftar'])->name('kendaraan.daftar');

// Route Auth (Hanya bisa diakses kalau SUDAH login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return redirect()->route('bengkel.index');
    });

    // Rute yang bisa diakses semua role (Admin, Manager, Karyawan, User)
    Route::get('/bengkel', [BengkelController::class, 'index'])->name('bengkel.index');

    // Rute Profil & Update Password (Semua user yang login)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Rute Manajemen User (Hanya Admin)
    Route::middleware('role:admin')->can('manage-users')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    // Rute Pengelolaan (Dilindungi Middleware role:admin,manager + Gate + Policy)
    Route::middleware('role:admin,manager')->group(function () {
        // Dilindungi Gate 'manage-bengkel' (Admin & Manager boleh)
        Route::get('/bengkel/create', [BengkelController::class, 'create'])
            ->can('manage-bengkel')
            ->name('bengkel.create');
        Route::post('/bengkel', [BengkelController::class, 'store'])
            ->can('manage-bengkel')
            ->name('bengkel.store');

        // Dilindungi Policy 'update' (Admin & Manager boleh)
        Route::get('/bengkel/{bengkel}/edit', [BengkelController::class, 'edit'])
            ->can('update', 'bengkel')
            ->name('bengkel.edit');
        Route::put('/bengkel/{bengkel}', [BengkelController::class, 'update'])
            ->can('update', 'bengkel')
            ->name('bengkel.update');

        // Dilindungi Policy 'delete' (Hanya Admin yang boleh, Manager -> 403)
        Route::delete('/bengkel/{bengkel}', [BengkelController::class, 'destroy'])
            ->can('delete', 'bengkel')
            ->name('bengkel.destroy');
    });
    // Rute Pengelolaan Armada Kendaraan
    Route::middleware('role:admin,manager,petugas')->group(function () {
        Route::get('/kendaraan/tambah', [ArmadaKendaraanController::class, 'index'])
            ->can('tambah-kendaraan')
            ->name('kendaraan.create');
        Route::post('/kendaraan', [ArmadaKendaraanController::class, 'store'])
            ->can('tambah-kendaraan')
            ->name('kendaraan.store');
        Route::get('/kendaraan/{kendaraan}/edit', [ArmadaKendaraanController::class, 'edit'])
            ->can('update', 'kendaraan')
            ->name('kendaraan.edit');
        Route::put('/kendaraan/{kendaraan}', [ArmadaKendaraanController::class, 'update'])
            ->can('update', 'kendaraan')
            ->name('kendaraan.update');
    });

    Route::delete('/kendaraan/{kendaraan}', [ArmadaKendaraanController::class, 'destroy'])
        ->middleware('role:admin')
        ->can('delete', 'kendaraan')
        ->name('kendaraan.destroy');
});

// Modul Paket Rental (Naila)
Route::get('/paket', [PaketRentalController::class, 'index'])->name('paket.index');

Route::middleware('auth')->group(function () {
    // Tambah: hanya yang lolos Gate 'tambah-paket' (admin)
    Route::get('/paket/tambah', [PaketRentalController::class, 'create'])
        ->can('tambah-paket')->name('paket.create');
    Route::post('/paket', [PaketRentalController::class, 'store'])
        ->can('tambah-paket')->name('paket.store');

    // Edit & update: admin dan manager, dibatasi Policy per data
    Route::middleware('role:admin,manager')->group(function () {
        Route::get('/paket/{paket}/edit', [PaketRentalController::class, 'edit'])
            ->can('update', 'paket')->name('paket.edit');
        Route::put('/paket/{paket}', [PaketRentalController::class, 'update'])
            ->can('update', 'paket')->name('paket.update');
    });

    // Hapus: hanya admin
    Route::delete('/paket/{paket}', [PaketRentalController::class, 'destroy'])
        ->middleware('role:admin')->can('delete', 'paket')->name('paket.destroy');
});

Route::get('/api/armada-kendaraan', function () {
    return \App\Models\ArmadaKendaraan::all();
});