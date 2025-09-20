<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GoogleService;

class MeetController extends Controller
{
    protected $google;

    /**
     * Inject GoogleService into the controller
     */
    public function __construct(GoogleService $google)
    {
        $this->google = $google;
    }

    /**
     * Step 1: Send user to Google consent screen
     */
    public function authorize()
    {
        try {
            return redirect()->away($this->google->getAuthUrl());
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Unable to start Google authorization: ' . $e->getMessage());
        }
    }

    /**
     * Step 2: Google will redirect back here with ?code=...
     */
    public function callback(Request $request)
    {
        $code = $request->get('code');

        if (!$code) {
            return redirect('/')->with('error', 'Google auth failed or was denied.');
        }

        try {
            $this->google->fetchAndSaveToken($code);
            return redirect('/')->with('success', 'Google connected successfully. You can now create Meet links.');
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Failed to fetch Google token: ' . $e->getMessage());
        }
    }

    /**
     * Step 3: Create a Google Meet meeting and redirect to its URL
     */
    public function create()
    {
        try {
            $meetLink = $this->google->createMeetEvent('Course Meeting', 60);
            return redirect()->away($meetLink);
        } catch (\Exception $e) {
            // If token missing/expired, send user to re-authorize
            return redirect()->route('google.authorize')
                             ->with('error', 'Please authorize Google first: ' . $e->getMessage());
        }
    }
}
