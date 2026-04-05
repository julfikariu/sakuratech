<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\GeneralController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::post('/contact/submit', [GeneralController::class, 'contactSubmit']);

Route::middleware('auth:sanctum')->group(function () {
	Route::post('/logout', [AuthController::class, 'logout']);

	Route::get('/user', function (Request $request) {
		return $request->user();
	});

	Route::get('/projects', [ProjectController::class, 'index']);
	Route::get('/projects/{id}', [ProjectController::class, 'show']);
	Route::post('/projects/files/{id}', [ProjectController::class, 'files']);

});
