<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BengkelApiController;
use App\Models\DaftarPaketRental;
use App\Models\ArmadaKendaraan;

// Route Endpoint RESTful API Bengkel
Route::apiResource('bengkels', BengkelApiController::class);

// Endpoint JSON Paket Rental
Route::get('/paket', function () {
    return response()->json([
        'success' => true,
        'message' => 'Daftar paket rental berhasil diambil',
        'data'    => DaftarPaketRental::all(),
    ]);
});

// Endpoint JSON Armada Kendaraan
Route::get('/armada', function () {
    return response()->json([
        'success' => true,
        'message' => 'Daftar armada kendaraan berhasil diambil',
        'data'    => ArmadaKendaraan::all(),
    ]);
});