<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/abaut', function () {
    return view('abaut', [
        'nombre' => 'ACTIVATE APP !!',
        'autor' => 'Eathan'
    ]);
})->name('abaut');

Route::get('/abaut/{nombre}', function (string $nombre) {
    return view('abaut', [
        'nombre' => $nombre,
        'autor' => 'Eathan'
    ]);
});

Route::get('/activate', function () {
    return "Probando Eathan";
});

// ACTIVIDADES

Route::get('/activities', [ActivityController::class, 'index'])
    ->name('activities.index');

Route::get('/activities/create', [ActivityController::class, 'create'])
    ->name('activities.create');

Route::get('/activities/{activity}', [ActivityController::class, 'show'])
    ->name('activities.show');

Route::post('/activities', [ActivityController::class, 'store'])
    ->name('activities.store');


