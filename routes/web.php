<?php

use App\Http\Controllers\PackingListController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PackingListController::class, 'redirect']);
Route::get('/api/{day}', [PackingListController::class, 'api']);
Route::get('/{day}', [PackingListController::class, 'show']);
