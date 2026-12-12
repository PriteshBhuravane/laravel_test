<?php

use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

Route::get('/', function () {
    return view('welcome');
})->withoutMiddleware([
    AddQueuedCookiesToResponse::class,
    PreventRequestForgery::class,
    ShareErrorsFromSession::class,
    StartSession::class,
]);
