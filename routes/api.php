<?php

use App\Http\Controllers\DynamicController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
 * |--------------------------------------------------------------------------
 * | API Routes
 * |--------------------------------------------------------------------------
 */

Route::group(['prefix' => 'v1'], function () {
    Route::get('test', function () {
        return response()->json(['message' => 'Hello World!']);
    });

    Route::group(['prefix' => 'page'], function () {
        Route::get("{page}", [DynamicController::class, "pageInformation"]);
    });
});
