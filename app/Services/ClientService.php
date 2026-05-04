<?php

namespace App\Services;

use App\Models\User;
use App\Models\Client;
use App\Mail\WelcomeEmail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ClientService
{
	/**
	 * Create a new client and associated user.
	 *
	 * @param array $data
	 * @return Client
	 */
	public function createClient(array $data): Client
	{
		return DB::transaction(function () use ($data) {
			$user = User::create([
				'name'     => $data['name'],
				'email'    => $data['email'],
				'password' => Hash::make($data['password']),
			]);

			// Assign role if Spatie Permission or similar is used
			if (method_exists($user, 'assignRole')) {
				$user->assignRole('Client');
			}

			$client = Client::create([
				'user_id'      => $user->id,
				'company_name' => $data['company_name'] ?? $data['name'],
				'phone'        => $data['phone'] ?? null,
				'address'      => $data['address'] ?? null,
				'website'      => $data['website'] ?? null,
				'status'       => $data['status'] ?? 'Active',
			]);

			// Send welcome email
			try {
				Mail::to($user->email)->send(new WelcomeEmail($user));
			} catch (\Exception $e) {
				\Log::error('Failed to send welcome email: ' . $e->getMessage());
			}

			return $client;
		});
	}

	/**
	 * Update an existing client and associated user.
	 *
	 * @param Client $client
	 * @param array $data
	 * @return Client
	 */
	public function updateClient(Client $client, array $data): Client
	{
		return DB::transaction(function () use ($client, $data) {
			// Update associated user
			$userData = [];
			if (isset($data['name'])) $userData['name'] = $data['name'];
			if (isset($data['email'])) $userData['email'] = $data['email'];
			if (isset($data['password']) && !empty($data['password'])) {
				$userData['password'] = Hash::make($data['password']);
			}

			if (!empty($userData)) {
				$client->user->update($userData);
			}

			// Update client data
			$clientData = array_intersect_key($data, array_flip([
				'company_name',
				'phone',
				'address',
				'website',
				'status'
			]));

			$client->update($clientData);

			return $client;
		});
	}
}
