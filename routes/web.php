<?php

use Illuminate\Support\Facades\Route;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


Route::redirect('/', '/login');
Route::livewire('/login', 'pages::auth.login')->name('login');

Route::get('/delegados', function () {
    return view('delegados.dashboard');
})->name('delegados.dashboard');


Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');



Route::middleware('auth')->prefix('portal')->group(function () {
    Route::livewire('/delegado', 'pages::portal.delegado')
        ->middleware('role:delegado')
        ->name('portal.delegado');

    Route::livewire('/coordinador', 'pages::portal.coordinador')
        ->middleware('role:coordinador')
        ->name('portal.coordinador');
});
