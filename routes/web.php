<?php

use App\Http\Controllers\QuoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/quotes', [QuoteController::class, 'index'])->name('quotes.index');
Route::get('/quote', [QuoteController::class, 'random'])->name('quote.random');
