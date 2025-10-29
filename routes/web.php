<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::view('/REM', 'REM', [
    'titulo' => 'REM - Página Personalizada',
    'mensaje' => '¡Bienvenido a la página REM!'
]);