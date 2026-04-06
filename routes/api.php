<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('api.key')->get('/v1/server-status', function () {
    return response()->json([
        'status' => 'Enterprise API is operational',
        'timestamp' => now()->toIso8601String(),
        'version' => '1.0.0'
    ]);
});
