<?php

use App\Http\Controllers\HasilController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'game');
Route::post('/hasil', [HasilController::class, 'store'])->middleware('throttle:20,1');

Route::view('/guru/login', 'guru.login');
Route::post('/guru/login', [HasilController::class, 'login'])->middleware('throttle:10,1');

Route::middleware(\App\Http\Middleware\Guru::class)->prefix('guru')->group(function () {
    Route::get('/', [HasilController::class, 'index']);
    Route::get('/rekap.csv', [HasilController::class, 'csv']);
    Route::post('/keluar', [HasilController::class, 'logout']);
    Route::get('/{hasil}', [HasilController::class, 'show'])->whereNumber('hasil');
    Route::post('/{hasil}/nilai', [HasilController::class, 'nilai'])->whereNumber('hasil');
    Route::post('/{hasil}/hapus', [HasilController::class, 'hapus'])->whereNumber('hasil');
});
