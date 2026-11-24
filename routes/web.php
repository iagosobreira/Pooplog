<?php

use App\Models\Deposicion;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::view('resumen', 'resumen')
    ->middleware(['auth'])
    ->name('resumen');

// Rederigimos la ruta raiz para que lleve al inicio de la página
Route::redirect('/', '/resumen')->name('home');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('/crear-deposicion', function () {
        return view('CrearDeposicion');
    })->name('crearDeposicion');

    Route::get('/editar-deposicion/{deposicion}', function (Deposicion $deposicion) {
        return view('CrearDeposicion', ['deposicion' => $deposicion]);
    })->name('editarDeposicion');

    Route::get('/ver-deposicion', function () {
        return view('VerDeposiciones');
    })->name('verDeposiciones');

    Route::view('/calendario', 'Calendario')->name('calendario');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
