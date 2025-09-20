<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Video;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// 👇 FOR GOOGLE MEET INTEGRATION
use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;

class CourseController extends Controller
{
    public function showCategory(Category $category)
    {
        $courses = Video::where('category_id', $category->id)->groupBy('course_name')->get();
        return view('courses.category', compact('category', 'courses'));
    }

    public function showCourse($course)
    {
        $videos = Video::where('course_name', $course)->get();
        $subscribed = false;
        if (Auth::check()) {
            $normalized = Str::lower(trim($course));
            $subscribed = DB::table('subscriptions')
                ->where('user_id', Auth::id())
                ->whereRaw('LOWER(TRIM(course_name)) = ?', [$normalized])
                ->exists();
        }
        return view('courses.show', compact('course', 'videos', 'subscribed'));
    }

    public function subscribe(Request $request, $course)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login or signup to subscribe.');
        }

        $userId = Auth::id();
        $normalized = Str::lower(trim($course));

        $exists = DB::table('subscriptions')
            ->where('user_id', $userId)
            ->whereRaw('LOWER(TRIM(course_name)) = ?', [$normalized])
            ->exists();

        if (!$exists) {
            $video = Video::where('course_name', $course)->whereNotNull('vendor_id')->first();
            if (!$video) {
                return redirect()->route('courses.purchase', $course)->with('error', 'No valid video found for this course.');
            }

            $createData = [
                'user_id' => $userId,
                'course_name' => $course,
                'video_id' => $video->id,
            ];

            if (Schema::hasColumn('subscriptions', 'payment_method') && $request->filled('payment_method')) {
                $createData['payment_method'] = $request->input('payment_method');
            }

            // Deduct wallet balance if payment method is wallet
            if ($request->input('payment_method') === 'wallet') {
                $user = Auth::user();
                $price = $video->price ?? 0;

                if ($user->wallet_balance >= $price) {
                    $user->wallet_balance -= $price;
                    $user->save();

                    // Credit vendor wallet with 70% of price
                    if ($video->vendor_id) {
                        $vendor = \App\Models\Vendor::find($video->vendor_id);
                        if ($vendor) {
                            $vendor->wallet_balance = ($vendor->wallet_balance ?? 0) + ($price * 0.7);
                            $vendor->save();
                        } else {
                            return redirect()->route('courses.purchase', $course)
                                ->with('error', 'Vendor not found. Wallet not credited.');
                        }
                    } else {
                        return redirect()->route('courses.purchase', $course)
                            ->with('error', 'Vendor ID missing in video. Wallet not credited.');
                    }
                } else {
                    return redirect()->route('courses.purchase', $course)
                        ->with('error', 'Insufficient wallet balance.');
                }
            }

            Subscription::create($createData);
        }

        return redirect()->route('courses.show', $course)
            ->with('success', 'Subscription active. You can now view videos.');
    }

    public function purchasePage($course)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login or signup to subscribe.');
        }
        $videos = Video::where('course_name', $course)->get();
        return view('courses.purchase', compact('course', 'videos'));
    }

    public function showSubject($subject)
    {
        $category = Category::where('name', $subject)->first();
        $courses = Video::where('category_id', $category ? $category->id : 0)->get();
        return view('courses.subject', compact('subject', 'courses'));
    }

    public function showAuthor($course)
    {
        $author = Video::where('course_name', $course)->first();
        return view('authors.show', compact('course', 'author'));
    }

    // ✅ GOOGLE MEET INTEGRATION — FINAL FIXED VERSION
    public function exploreVideoCourses()
    {
        // Check if user is logged in
        if (!auth()->check()) {
            return redirect('/login');
        }

        $client = new Client();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));
        $client->setScopes(['https://www.googleapis.com/auth/calendar.events']); // ✅ FIXED: No extra spaces
        $client->setAccessType('offline');

        // If no token, redirect to login
        if (!$client->getAccessToken()) {
            return redirect($client->createAuthUrl());
        }

        // Create calendar event with Google Meet
        $service = new Calendar($client);
        $event = new Event([
            'summary' => 'Swivtrek Video Course Session',
            'description' => 'Join this live video course.',
            'start' => [
                'dateTime' => date('c', strtotime('+1 hour')),
                'timeZone' => 'Asia/Kolkata',
            ],
            'end' => [
                'dateTime' => date('c', strtotime('+2 hours')),
                'timeZone' => 'Asia/Kolkata',
            ],
            'conferenceData' => [
                'createRequest' => [
                    'requestId' => uniqid(),
                    'conferenceSolutionKey' => [
                        'type' => 'hangoutsMeet',
                    ],
                ],
            ],
        ]);

        $event->setConferenceDataVersion(1);

        try {
            $createdEvent = $service->events->insert('primary', $event, [
                'conferenceDataRequired' => true,
            ]);
            $meetLink = $createdEvent->getHangoutLink();

            // ✅ Optional: Log success
            \Log::info('Google Meet created for user ' . auth()->id(), [
                'meet_link' => $meetLink,
            ]);

            return redirect($meetLink);
        } catch (\Exception $e) {
            \Log::error('Google Meet creation failed for user ' . auth()->id() . ': ' . $e->getMessage());
            return redirect()->route('meeting.error');
        }
    }
}