<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Services\ClientService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegisterRequest;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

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
	 * Handle forgot password.
	 */
	public function forgotPassword(Request $request)
	{
		$request->validate(['email' => 'required|email']);

		$status = Password::sendResetLink(
			$request->only('email')
		);

		return $status === Password::RESET_LINK_SENT
			? response()->json(['status' => 'success', 'message' => __($status)])
			: response()->json(['status' => 'error', 'message' => __($status)], 400);
	}

	/**
	 * Handle password reset.
	 */
	public function resetPassword(Request $request)
	{
		$request->validate([
			'token' => 'required',
			'email' => 'required|email',
			'password' => 'required|min:8|confirmed',
		]);

		$status = Password::reset(
			$request->only('email', 'password', 'password_confirmation', 'token'),
			function (User $user, string $password) {
				$user->forceFill([
					'password' => Hash::make($password)
				])->setRememberToken(Str::random(60));

				$user->save();

				event(new PasswordReset($user));
			}
		);

		return $status === Password::PASSWORD_RESET
			? response()->json(['status' => 'success', 'message' => __($status)])
			: response()->json(['status' => 'error', 'message' => __($status)], 400);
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

	/**
	 * Update user profile.
	 */
	public function updateProfile(Request $request)
	{
		$user = $request->user();

		$validated = $request->validate([
			'name' => 'required|string|max:255',
			'phone' => 'nullable|string|max:20',
			'job_title' => 'nullable|string|max:255',
		]);

		$user->update($validated);

		return response()->json([
			'status' => 'success',
			'message' => 'Profile updated successfully',
			'data' => [
				'user' => $user
			]
		]);
	}

	/**
	 * Update user password.
	 */
	public function updatePassword(Request $request)
	{
		$request->validate([
			'current_password' => 'required|current_password',
			'password' => 'required|min:8|confirmed',
		]);

		$user = $request->user();
		$user->update([
			'password' => Hash::make($request->password)
		]);

		return response()->json([
			'status' => 'success',
			'message' => 'Password updated successfully'
		]);
	}
}
