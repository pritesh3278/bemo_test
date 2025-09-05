<?php

use App\Http\Controllers\Api\StatsController;
use App\Http\Controllers\Api\TicketController;
use Illuminate\Support\Facades\Route;

Route::apiResource('tickets', TicketController::class);
Route::post('tickets/{ticket}/classify', [TicketController::class, 'classify']);
Route::get('stats', [StatsController::class, 'index']);