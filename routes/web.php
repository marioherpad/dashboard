<?php

use Illuminate\Support\Facades\Route;

// Ruta para la página principal
Route::get('/', function () {
    return view('dashboard'); // Asegúrate de que 'welcome' es el nombre del archivo Blade
});
