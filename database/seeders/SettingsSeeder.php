<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		$settings = [
			// General
			['group' => 'general', 'key' => 'company_name', 'value' => 'SakuraTech'],
			['group' => 'general', 'key' => 'company_address', 'value' => ''],
			['group' => 'general', 'key' => 'company_phone', 'value' => ''],
			['group' => 'general', 'key' => 'company_email', 'value' => ''],
			['group' => 'general', 'key' => 'company_logo', 'value' => ''],

			// System
			['group' => 'system', 'key' => 'currency_symbol', 'value' => '$'],
			['group' => 'system', 'key' => 'timezone', 'value' => 'UTC'],
			['group' => 'system', 'key' => 'date_format', 'value' => 'Y-m-d'],
		];

		foreach ($settings as $setting) {
			Setting::firstOrCreate(
				['key' => $setting['key']],
				$setting
			);
		}
	}
}
