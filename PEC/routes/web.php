<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('Inicio');

Route::get('/inicio', function () {
    return view('inicio');
})->name('inicio');

Route::get('/contenido', function () {
    return view('contenido');
})->name('Contenido');

Route::get('/acerca-de', function () {
    return view('Acerca_de');
})->name('Acercade');

Route::get('/contacto', function () {
    return view('contacto');
})->name('Contacto');