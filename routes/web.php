<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'nama' => 'Syumaylah',
        'hobbies' => ['Membaca', 'Traveling', 'Nonton Film']
    ]);
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/profile/{name?}', function ($name = null) {
    return view('profile', ['name' => $name]);
});
