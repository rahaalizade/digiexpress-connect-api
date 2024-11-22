<?php

use App\Http\Controllers\DynamicController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\JobsController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\TeamController;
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
        Route::get("{page}", [DynamicController::class, "pageInformation"]); // [X] //
    });

    Route::group(['prefix' => 'gallery'], function () {
        Route::get("list", [GalleryController::class, "list"]); // [X] //
        Route::get("{gallery}", [GalleryController::class, "get"]); // [X] //
    });

    Route::group(['prefix' => 'slider'], function () {
        Route::get("list", [SliderController::class, "list"]); // [X] //
    });

    Route::group(['prefix' => 'teams'], function () {
        // Searchable and team
        Route::get("list", [TeamController::class, "list"]);
        Route::get("{team}", [TeamController::class, "get"]);
    });

    Route::group(['prefix' => 'jobs'], function () {
        // Searchable and team
        Route::get("/", [JobsController::class, "allList"]);
        Route::get("{team}/jobs", [JobsController::class, "list"]);
        Route::get("{job}", [JobsController::class, "get"]);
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
