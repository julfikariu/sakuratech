<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\GeneralController;
use App\Http\Controllers\Api\ServiceController as ApiServiceController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/password/email', [AuthController::class, 'forgotPassword']);
Route::post('/password/reset', [AuthController::class, 'resetPassword']);

Route::post('/contact/submit', [GeneralController::class, 'contactSubmit']);

Route::get('/services', [ApiServiceController::class, 'index']);
Route::get('/services/featured', [ApiServiceController::class, 'featured']);
Route::get('/services/{slug}', [ApiServiceController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
	Route::post('/logout', [AuthController::class, 'logout']);

	Route::get('/user', function (Request $request) {
		return $request->user();
	});
	Route::post('/user/update-profile', [AuthController::class, 'updateProfile']);
	Route::post('/user/update-password', [AuthController::class, 'updatePassword']);

	Route::get('/projects', [ProjectController::class, 'index']);
	Route::get('/projects/{id}', [ProjectController::class, 'show']);
	Route::post('/projects/files/{id}', [ProjectController::class, 'files']);

});
