<?php

use App\Http\Controllers\AnimalTranslationController;
use Illuminate\Support\Facades\Route;

Route::post('/translate-animal-signal', AnimalTranslationController::class);
