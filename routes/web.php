<?php

use App\Support\Quotes;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', ['quote' => Quotes::random()]);
});