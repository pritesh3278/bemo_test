<?php

use Illuminate\Support\Facades\Route;

// Your API routes
Route::prefix('api')->group(function () {
    Route::apiResource('tickets', 'App\Http\Controllers\Api\TicketController');
    Route::post('tickets/{ticket}/classify', 'App\Http\Controllers\Api\TicketController@classify');
    Route::get('stats', 'App\Http\Controllers\Api\StatsController@index');
});

// SPA fallback route - should be at the end of the file
Route::get('/{any}', function () {
    return view('app'); // This should render your main Blade template
})->where('any', '.*');