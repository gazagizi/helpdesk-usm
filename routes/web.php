<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{TicketController, AuthController, PelaporController};

Route::get('/', fn () => redirect()->route('tickets.index'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:5,1')->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::resource('tickets', TicketController::class);
    Route::get('/profil-pelapor', [PelaporController::class, 'profil'])
        ->name('pelapor.profil');
});

// Halaman bukti instalasi (tetap publik, tidak berisi data pengguna aplikasi).
Route::get('/cek-instalasi', function () {
    return view('cek-instalasi', [
        'namaAplikasi' => 'Helpdesk TI Kampus',
        'versiPhp' => PHP_VERSION,
        'nama' => 'Ghaza Atnandha Devgan',
        'kelas' => 'Pemrograman Framework',
        'alat' => [
            'PHP ' . PHP_VERSION . ' (Laravel Herd)',
            'Composer 2.10.3',
            'Git 2.54.0',
        ],
    ]);
});
