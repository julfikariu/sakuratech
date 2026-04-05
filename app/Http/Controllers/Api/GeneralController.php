<?php
namespace App\Http\Controllers\Api;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Contact;

class GeneralController extends Controller
{
	/**
	 * Handle contact form submission.
	 */
	public function contactSubmit(Request $request)
	{
		$validated = $request->validate([
			'name' => 'required|string|max:255',
			'email' => 'required|email|max:255',
			'subject' => 'required|string|max:255',
			'message' => 'required|string',
		]);

		Contact::create($validated);

		return response()->json([
			'status' => 'success',
			'message' => 'Your message has been received successfully.',
		], 200);
	}
}
