<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanSiswaController;
use App\Http\Controllers\PeminjamanAdminController;
use App\Http\Middleware\AuthSession;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Middleware\RoleMiddleware;

Route::get('/', function () {
    return view('landing');
});


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware([AuthSession::class, RoleMiddleware::class . ':admin'])
    ->prefix('admin')
    ->group(function () {

        /* ===== DASHBOARD ADMIN ===== */
        Route::get('/dashboard', [DashboardAdminController::class, 'index']);

        /* ===== CRUD SISWA ===== */
        Route::get('/siswa', [SiswaController::class, 'index']);
        Route::get('/siswa/create', [SiswaController::class, 'create']);
        Route::post('/siswa', [SiswaController::class, 'store']);
        Route::get('/siswa/{id_siswa}/edit', [SiswaController::class, 'edit']);
        Route::put('/siswa/{id_siswa}', [SiswaController::class, 'update']);
        Route::delete('/siswa/{id_siswa}', [SiswaController::class, 'destroy']);

        /* ===== CRUD BUKU ===== */
        Route::get('/buku', [BukuController::class, 'index']);
        Route::get('/buku/create', [BukuController::class, 'create']);
        Route::post('/buku', [BukuController::class, 'store']);
        Route::get('/buku/{id_buku}/edit', [BukuController::class, 'edit']);
        Route::put('/buku/{id_buku}', [BukuController::class, 'update']);
        Route::delete('/buku/{id_buku}', [BukuController::class, 'destroy']);

        /* ===== DETAIL & STOCK OPNAME ===== */
        Route::get('/buku/{id_buku}/detail', [BukuController::class, 'detail']);
        /* ===== STOCK OPNAME ===== */
        Route::get('/buku/stock-opname', [BukuController::class, 'stockOpname']);
        Route::post('/buku/stock-opname', [BukuController::class, 'storeStockOpname']);

        // Route::get('/buku/{id_buku}/stock-opname', [BukuController::class, 'stockOpname']);
        // Route::post('/buku/{id_buku}/stock-opname', [BukuController::class, 'storeStockOpname']);
    
        /* ===== PEMINJAMAN (ADMIN) ===== */
        Route::get('/peminjaman', [PeminjamanAdminController::class, 'index']);

        // Approve peminjaman (stok berkurang)
        Route::put('/peminjaman/{id}/approve', [PeminjamanAdminController::class, 'approve']);

        // Kembalikan buku (stok bertambah)
        Route::put('/peminjaman/{id}/kembalikan', [PeminjamanAdminController::class, 'kembalikan']);
    });

/*
|--------------------------------------------------------------------------
| SISWA AREA
|--------------------------------------------------------------------------
*/
Route::middleware([AuthSession::class, RoleMiddleware::class . ':siswa'])
    ->prefix('siswa')
    ->group(function () {

        /* ===== DASHBOARD SISWA ===== */
        Route::get('/dashboard', [PeminjamanSiswaController::class, 'index']);

        /* ===== AJUKAN PINJAM BUKU ===== */
        Route::post('/pinjam/{id_buku}', [PeminjamanSiswaController::class, 'pinjam']);

        /* ===== RIWAYAT PEMINJAMAN SISWA ===== */
        Route::get('/peminjaman', [PeminjamanSiswaController::class, 'riwayat']);

    });