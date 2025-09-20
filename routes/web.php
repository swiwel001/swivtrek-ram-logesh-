<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FreelancingController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\MeetController; // ✅ Import added
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [FreelancingController::class, 'showmain'])->name('home');

// Authenticated routes (require login)
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Wallet
    Route::get('/wallet', [ProfileController::class, 'wallet'])->name('wallet');
    Route::post('/wallet/add', [ProfileController::class, 'addMoney'])->name('wallet.add');

    // Form submission (protected)
    Route::post('/formdata', [FreelancingController::class, 'formdata'])->name('formdata.store');

    // Course subscription
    Route::post('/courses/{course}/subscribe', [CourseController::class, 'subscribe'])->name('courses.subscribe');

    // Video streaming
    Route::get('/stream-video/{id}', [VideoController::class, 'stream'])->name('video.stream');

    // Google Meet integration — only logged-in users
    Route::get('/video-courses/explore', [CourseController::class, 'exploreVideoCourses'])->name('video.explore');

    // Vendor dashboard (if user is vendor)
    Route::middleware('vendor')->group(function () {
        Route::get('/vendor/profile', [VendorController::class, 'profile'])->name('vendor.profile');
        Route::get('/vendor/wallet', [VendorController::class, 'wallet'])->name('vendor.wallet');
        Route::post('/vendor/wallet/withdraw', [VendorController::class, 'withdraw'])->name('vendor.wallet.withdraw');
    });
});

// Public routes (no auth required)
Route::middleware('web')->group(function () {

    // Freelancing pages
    Route::get('/livecatagories', [FreelancingController::class, 'livecatagories'])->name('live.categories');
    Route::get('/videocatagories', [FreelancingController::class, 'videocatagories'])->name('video.categories');
    Route::get('/bronze', [FreelancingController::class, 'bronze'])->name('plans.bronze');
    Route::get('/bronze_details', [FreelancingController::class, 'bronze_details'])->name('plans.bronze.details');
    Route::get('/silver', [FreelancingController::class, 'silver'])->name('plans.silver');
    Route::get('/silver_details', [FreelancingController::class, 'silver_details'])->name('plans.silver.details');
    Route::get('/gold', [FreelancingController::class, 'gold'])->name('plans.gold');
    Route::get('/gold_details', [FreelancingController::class, 'gold_details'])->name('plans.gold.details');
    Route::get('/diamond', [FreelancingController::class, 'diamond'])->name('plans.diamond');
    Route::get('/diamond_details', [FreelancingController::class, 'diamond_details'])->name('plans.diamond.details');

    // Forms
    Route::get('/form', [FreelancingController::class, 'form'])->name('form.show');

    // Course & Video routes
    Route::get('/videos/{subject}', [CourseController::class, 'showSubject'])->name('videos.subject');
    Route::get('/categories/{category}', [CourseController::class, 'showCategory'])->name('categories.show');
    Route::get('/courses/{course}', [CourseController::class, 'showCourse'])->name('courses.show');
    Route::get('/purchase/{course}', [CourseController::class, 'purchasePage'])->name('courses.purchase');
    Route::get('/authors/{course}', [CourseController::class, 'showAuthor'])->name('authors.show');

    // Video upload (consider moving inside auth group if only vendors should access)
    Route::get('/courses/upload', [VideoController::class, 'create'])->name('courses.upload');
    Route::post('/courses/upload', [VideoController::class, 'store'])->name('courses.upload.store');

    // Vendor auth (public)
    Route::get('/vendor/register', [VendorController::class, 'showRegistrationForm'])->name('vendor.register.form');
    Route::post('/vendor/register', [VendorController::class, 'register'])->name('vendor.register');
    Route::get('/vendor/login', [VendorController::class, 'showLoginForm'])->name('vendor.login.form');
    Route::post('/vendor/login', [VendorController::class, 'login'])->name('vendor.login');
    Route::post('/vendor/logout', [VendorController::class, 'logout'])->name('vendor.logout');

    // Registration details
    Route::get('/details', [FreelancingController::class, 'showRegistrations'])->name('registrations.show');

    // Custom error page — accessible to all
    Route::view('/meeting-error', 'errors.meeting')->name('meeting.error');
    Route::get('/video-courses/explore', [CourseController::class, 'exploreVideoCourses'])->name('video-courses.explore');

    // ✅ Google Meet routes
    Route::get('/google/authorize', [MeetController::class, 'authorize'])->name('google.authorize');
    Route::get('/google/callback',  [MeetController::class, 'callback'])->name('google.callback');
    Route::get('/join-meet',        [MeetController::class, 'create'])->name('meet.create');
});

// Include external route files
require __DIR__ . '/video_routes.php';
require __DIR__ . '/auth.php';
