<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UrlShortenerController;

Route::get('/', [UrlShortenerController::class, 'index']);
Route::post('/shorten', [UrlShortenerController::class, 'store']);

Route::get('/{shortcode}', [UrlShortenerController::class, 'redirect']);


