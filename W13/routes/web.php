<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Hello Bro!';
});

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/hello/{nama?}', function (string $nama = 'Bro') {
    return view('hello', ['nama' => $nama]);
});
