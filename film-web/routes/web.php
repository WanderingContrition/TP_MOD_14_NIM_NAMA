<?php

use App\Http\Controllers\FilmController;

Route::get('/', [FilmController::class, 'index']);
Route::post('/films', [FilmController::class, 'store']);
Route::get('/films/{id}/edit', [FilmController::class, 'edit']);
Route::post('/films/{id}', [FilmController::class, 'update']);
Route::get('/films/{id}/delete', [FilmController::class, 'destroy']);
