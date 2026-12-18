<?php

use App\Support\Quotes;
use Illuminate\Support\Facades\Route;

Route::get('/quote', function () {
    return response()->json(Quotes::random(), 200, [], JSON_UNESCAPED_UNICODE);
});