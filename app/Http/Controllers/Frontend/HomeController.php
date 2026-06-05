<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Models\Lead;
use Illuminate\Support\Facades\Mail;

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

        $portfolios = Portfolio::where('status', 1)
            ->latest()
            ->get();

        // Return the Blade view at resources/views/frontend/index.blade.php
        return view('frontend.index', compact('services', 'portfolios'));
    }

    /**
     * Display the frontend about page using Blade.
     */
    public function about()
    {
        return view('frontend.about');
    }

    /**
     * Display the frontend contact page using Blade.
     */
    public function contact()
    {
        $services = Service::where('status', true)
            ->orderBy('sort_order')
            ->get();

        return view('frontend.contact', compact('services'));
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
     * Display the frontend portfolio page using Blade.
     */
    public function portfolio()
    {
        $portfolios = Portfolio::where('status', 1)
            ->latest()
            ->get();

        return view('frontend.portfolio.index', compact('portfolios'));
    }

	/**
     * Store a new contact form submission as a lead.
     */
    public function contactStore(Request $request)
    {
		// dd($request);
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'service_id' => 'nullable|exists:services,id',
            'message' => 'required|string',
        ]);

        Lead::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'phone' => $validatedData['phone'],
            'subject' => $validatedData['subject'],
            'service_id' => $validatedData['service_id'],
            'message' => $validatedData['message'],
            'source' => 'landing_page',
        ]);

        return redirect()->back()->with('success', 'Thank you! Your message has been sent successfully.');
    }
}
