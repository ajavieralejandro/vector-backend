<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Hola es mi pagina de inicio');
});
