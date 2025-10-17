<?php

use App\Http\Controllers\GameTurnsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('game-turns', [GameTurnsController::class, 'getTurns']);

