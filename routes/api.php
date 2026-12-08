<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ItemController;

Route::apiResource('categories', CategoryController::class);

Route::apiResource('items', ItemController::class);
