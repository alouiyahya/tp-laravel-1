<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RecommandationController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/films', [FilmController::class, 'index']);

Route::get('/films/recherche', [FilmController::class, 'search']);

Route::get('/films/{id}', [FilmController::class, 'show']);

Route::get('/recommandation',[RecommandationController::class, 'form']);

Route::post('/recommandation/envoyer', [RecommandationController::class, 'save']);
?>