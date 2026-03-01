<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Services\ClientService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegisterRequest;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
	protected $clientService;

	public function __construct(ClientService $clientService)
	{
		$this->clientService = $clientService;
	}

	/**
	 * Handle user registration.
	 */
	public function register(RegisterRequest $request)
	{
		try {
			$client = $this->clientService->createClient($request->validated());
			$user = $client->user;

			$token = $user->createToken('auth_token')->plainTextToken;

			return response()->json([
				'status' => 'success',
				'message' => 'User registered successfully',
				'data' => [
					'user' => $user,
					'access_token' => $token,
				]
			], 201);
		} catch (\Exception $e) {
			return response()->json([
				'status' => 'error',
				'message' => 'Registration failed: ' . $e->getMessage(),
			], 500);
		}
	}

	/**
	 * Handle user login.
	 */
	public function login(LoginRequest $request)
	{
		$user = User::where('email', $request->email)->first();

		if (!$user || !Hash::check($request->password, $user->password)) {
			throw ValidationException::withMessages([
				'email' => ['The provided credentials are incorrect.'],
			]);
		}

		$token = $user->createToken('auth_token')->plainTextToken;

		return response()->json([
			'status' => 'success',
			'message' => 'Login successful',
			'data' => [
				'user' => $user,
				'access_token' => $token,
			]
		]);
	}

	/**
	 * Handle user logout.
	 */
	public function logout(Request $request)
	{
		// Revoke the token that was used to authenticate the current request
		$request->user()->currentAccessToken()->delete();

		return response()->json([
			'status' => 'success',
			'message' => 'Successfully logged out'
		]);
	}
}
