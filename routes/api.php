<?php

use App\Http\Controllers\Api\ScrapRateController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:60,1')->group(function () {

    Route::get('/scrap-categories', [
        ScrapRateController::class,
        'categories'
    ]);

    Route::get('/rates', [
        ScrapRateController::class,
        'index'
    ]);

    Route::get('/scrap-categories/{scrapCategory}/rate', [
        ScrapRateController::class,
        'show'
    ]);

});