<?php

use App\Http\Middleware\AturBahasa;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('bahasa/{bahasa}', function (string $bahasa) {
    session(['bahasa' => $bahasa]);

    return redirect()->back(fallback: route('home'));
})->whereIn('bahasa', AturBahasa::DIDUKUNG)->name('bahasa');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
