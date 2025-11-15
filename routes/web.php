<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/developer', function () {
    return view('developer');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/chatbot', function () {
    return view('chatbot');
});

