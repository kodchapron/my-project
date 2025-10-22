<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;

Route::get('/', function () {
    return view('welcome');
});

Route::controller(MovieController::class)
    ->prefix('/movies')
    ->name('movies.')
    ->group(static function (): void {
        Route::get('', 'show')->name('show');
    });