<?php

use App\Http\Controllers\PelaporController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/tickets'));
Route::get('/tickets', [TicketController::class, 'index'])
    ->name('tickets.index');
Route::get('/tickets/{ticket}', [TicketController::class, 'show'])
    ->name('tickets.show');
Route::get('/profil-pelapor', [PelaporController::class, 'profil'])
    ->name('pelapor.profil');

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
