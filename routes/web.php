<?php

use App\Http\Controllers\KaraokeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KaraokeController::class, 'showKaraoke'])->name('karaoke.show');
Route::post('/', [KaraokeController::class, 'generateKaraoke'])->name('karaoke.generate');