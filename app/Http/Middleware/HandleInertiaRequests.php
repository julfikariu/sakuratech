<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Inertia\Middleware;
use FontLib\Table\Type\name;
use Illuminate\Http\Request;
use Illuminate\Foundation\Inspiring;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        // return parent::version($request);
        return null;
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {

        if ($request->wantsModal()) {
            return [];
        }

        [$message, $author] = str(Inspiring::quotes()->random())->explode('-');

		$settings = Setting::where('group', 'general')->pluck('value', 'key')->toArray();

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'quote' => ['message' => trim($message), 'author' => trim($author)],
            'auth' => [
                'user' => $request->user(),
                'permissions' => $request->user() ? $request->user()->getAllPermissions()->pluck('name') : [],
                'roles' => $request->user() ? $request->user()->getRoleNames() : [],
            ],
            'flash' => [
                'message' => fn () => $request->session()->get('flash.message'),
                'type' => fn () => $request->session()->get('flash.type', 'success'),
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
			'general_settings' => [
				'name' => $settings['company_name'] ?? config('app.name'),
				'logo' => $settings['company_logo'] ?? asset('logo.png'),
				'favicon' => config('app.favicon'),
				'address' => $settings['company_address'] ?? config('app.address'),
				'email' => $settings['company_email'] ?? config('app.email'),
				'phone' => $settings['company_phone'] ?? config('app.phone'),
			],
        ];
    }
}
