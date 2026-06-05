<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the frontend home page using Blade.
     */
    public function index()
    {
		if (request()->header('X-Inertia')) {
			return inertia()->location(route('home'));
		}

        $services = Service::where('status', true)
            ->orderBy('sort_order')
            ->get();

        // Return the Blade view at resources/views/frontend/index.blade.php
        return view('frontend.index', compact('services'));
    }


    /**
     * Display the frontend service page using Blade.
     */
    public function service()
    {
        $services = Service::where('status', true)
            ->orderBy('sort_order')
            ->get();

        return view('frontend.service.index', compact('services'));
    }

    /**
     * Display the frontend service details page using Blade.
     */
    public function serviceDetails($slug)
    {
        $service = Service::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        $relatedServices = Service::where('status', true)
            ->where('id', '!=', $service->id)
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        return view('frontend.service.details', compact('service', 'relatedServices'));
    }

    /**
     * Display the frontend project page using Blade.
     */
    public function project()
    {
        return view('frontend.project.index');
    }

    /**
     * Display the frontend project details page using Blade.
     */
    public function projectDetails($slug)
    {
        $view = 'frontend.project.'.$slug;
        return view($view, compact('slug'));
    }
}
