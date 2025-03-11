<?php

use App\Http\Controllers\DynamicController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GuidelineController;
use App\Http\Controllers\JobsController;
use App\Http\Controllers\LotteryController;
use App\Http\Controllers\PodcastController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\OperationController;
use App\Http\Controllers\PapersController;
use App\Http\Controllers\TechnicalDocController;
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
        Route::post("{gallery}/like", [GalleryController::class, "like"])->middleware('throttle:10,1');
    });

    Route::group(['prefix' => 'slider'], function () {
        Route::get("list", [SliderController::class, "list"]); // [X] //
    });

    Route::group(['prefix' => 'teams'], function () {
        // Searchable and team
        Route::get("list", [TeamController::class, "list"]);
        Route::get("{team}", [TeamController::class, "get"]);
    });

    Route::group(['prefix' => 'operations'], function () {
        Route::get("list", [OperationController::class, "list"]);
        Route::get("{team}", [OperationController::class, "get"]);
    });

    Route::group(['prefix' => 'categories'], function () {
        Route::get("list", [OperationController::class, "categoryList"]);
    });

    Route::group(['prefix' => 'papers'], function () {
        Route::get("list", [PapersController::class, "list"]);
        Route::get("{team}", [PapersController::class, "get"]);
    });

    Route::group(['prefix' => 'guideline'], function () {
        Route::get("list", [GuidelineController::class, "list"]);
        Route::get("{guideline}", [GuidelineController::class, "get"]);
    });

    Route::group(['prefix' => 'technical_docs'], function () {
        Route::get("list", [TechnicalDocController::class, "list"]);
        Route::get("{technical_doc}", [TechnicalDocController::class, "get"]);
    });

    Route::group(['prefix' => 'jobs'], function () {
        // Searchable and team
        Route::get("/", [JobsController::class, "allList"]);
        Route::get("{team}/jobs", [JobsController::class, "list"]);
        Route::get("{job}", [JobsController::class, "get"]);
    });

    Route::group(['prefix' => 'podcast'], function () {
        // Searchable and team
        Route::get("list", [PodcastController::class, "list"]);
        Route::get("{podcast}", [PodcastController::class, "get"]);
        Route::post("{podcast}/like", [PodcastController::class, "like"])->middleware('throttle:10,1');
    });

    Route::group(['prefix' => 'blog'], function () {
        // Searchable and team
        Route::get("list", [PostController::class, "list"]);
        Route::get("{post}", [PostController::class, "get"]);
        Route::post("{post}/like", [PostController::class, "like"])->middleware('throttle:like');
    });

    Route::group(['prefix' => 'file'], function () {
        Route::post('upload', [DynamicController::class, 'upload']);
    });

    Route::group(['prefix' => 'form'], function () {
        Route::get('{slug}',
            [FormController::class, 'getBySlug']);
        Route::post('{slug}/submit',
            [FormController::class, 'submit']);
    });

    Route::group(['prefix' => 'lottery'], function () {
        Route::get('q', [LotteryController::class, 'q']);
        Route::get('chance', [LotteryController::class, 'chance']);
    });
});
