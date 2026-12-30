<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/kebijakan-privasi', 'kebijakan-privasi')->name('kebijakan-privasi');
