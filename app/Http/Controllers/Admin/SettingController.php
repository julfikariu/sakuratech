<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
	/**
	 * Display the settings page.
	 */
	public function index()
	{
		// Group settings by their 'group' column
		$settings = Setting::all()->groupBy('group');

		return Inertia::render('admin/settings/Index', [
			'settings' => $settings,
		]);
	}

	/**
	 * Update settings.
	 */
	public function update(Request $request)
	{
		$data = $request->except(['_token', '_method']);

		foreach ($data as $key => $value) {
			Setting::set($key, $value);
		}

		return redirect()->back()->with('success', 'Settings updated successfully.');
	}

	public function general()
    {
        $settings = Setting::where('group', 'general')->pluck('value', 'key')->toArray();

        return Inertia::render('admin/settings/General', [
            'settings' => $settings
        ]);
    }

    public function updateGeneral(Request $request)
    {

        $data = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'company_phone' => 'nullable|string|max:20',
            'company_email' => 'nullable|email|max:255',
            'company_logo' => 'nullable',
			'signature' => 'nullable|string',
        ]);

        foreach ($data as $key => $value) {
            if ($key === 'company_logo' && $request->hasFile('company_logo')) {
                $file = $request->file('company_logo');
                $path = $file->store('logos', 'public');
                $value = '/storage/' . $path;
            }

            if ($key === 'company_logo' && !$request->hasFile('company_logo')) {
                continue; // Don't overwrite existing logo if no new file uploaded
            }

            Setting::updateOrCreate(
                ['key' => $key, 'group' => 'general'],
                ['value' => $value ?? '']
            );
        }

        return redirect()->back()->with('flash', [
            'message' => 'General settings updated successfully!',
            'type' => 'success'
        ]);
    }

}
