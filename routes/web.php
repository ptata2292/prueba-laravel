<?php

use Illuminate\Support\Facades\Route;
use FmTod\Quotes\Http\Controllers\QuoteController;

Route::group(['middleware' => ['web']], function () {
    Route::get('/quotes-ui', [QuoteController::class, 'index']);
    Route::get('/quotes-ui/{any}', [QuoteController::class, 'index'])->where('any', '.*');
});
