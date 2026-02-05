<?php

use Illuminate\Support\Facades\Route;
use FmTod\Quotes\Http\Controllers\QuoteController;

Route::group(['prefix' => 'api/quotes-package', 'middleware' => ['api']], function () {
    Route::get('/quotes', [QuoteController::class, 'apiIndex']);
    Route::get('/quotes/{id}', [QuoteController::class, 'apiShow']);
});
