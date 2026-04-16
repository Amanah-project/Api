<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ArticleController;

Route::middleware(['force.json'])->group(function () {
	Route::apiResource('articles', ArticleController::class);
});