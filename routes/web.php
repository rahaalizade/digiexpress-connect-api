<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'ping' => 'pong',
        'developer' => 'www.najafian.co'
    ]);
});
