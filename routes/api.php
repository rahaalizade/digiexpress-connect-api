<?php

use App\Http\Controllers\DynamicController;
use App\Http\Controllers\GalleryController;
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

    Route::group(['prefix' => 'gallery'], function () {
        // Searchable and team
        Route::get("list", [GalleryController::class, "list"]);
        Route::get("{gallery}", [GalleryController::class, "get"]);
    });

    Route::group(['prefix' => 'slider'], function () {
        // PAGE
        Route::get("list", [GalleryController::class, "list"]);
    });

    Route::group(['prefix' => 'teams'], function () {
        // Searchable and team
        Route::get("list", [GalleryController::class, "list"]);
        Route::get("{team}", [GalleryController::class, "list"]);
    });

    Route::group(['prefix' => 'jobs'], function () {
        // Searchable and team
        Route::get("{team}/jobs", [GalleryController::class, "list"]);
        Route::get("{job}", [GalleryController::class, "list"]);
    });

    Route::group(['prefix' => 'podcast'], function () {
        // Searchable and team
        Route::get("list", [GalleryController::class, "list"]);
        Route::get("{podcast}", [GalleryController::class, "list"]);
    });

    Route::group(['prefix' => 'blog'], function () {
        // Searchable and team
        Route::get("list", [GalleryController::class, "list"]);
        Route::get("{post}", [GalleryController::class, "list"]);
    });
});
