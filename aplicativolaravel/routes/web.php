<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function() {
    return view('index');
});

Route::get('/saudacao/{nome}', function ($nome) {
    return 'Olá, ' . $nome;
});




