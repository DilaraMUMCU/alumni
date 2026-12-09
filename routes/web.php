<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ApiUserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ApiAnnouncementController;
use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\ApiJobPostingController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ApiApplicationController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\SwaggerSpec;
use App\Http\Middleware\Guardian404Middleware;
use App\Http\Middleware\ErrorLogWriter;
use App\Models\User;
use App\Models\Announcement;
use App\Models\JobPosting;
use App\Models\Application;

// 1. & 5. Adım: Base URL (/) -> Modern Alumni Homepage
Route::get('/', function () {
    try {
        $stats = [
            'users_count'         => User::count(),
            'announcements_count' => Announcement::count(),
            'job_postings_count'  => JobPosting::count(),
            'applications_count'  => Application::count(),
        ];
        $latestJobs = JobPosting::with('applications')->latest()->take(4)->get();
        $latestAnnouncements = Announcement::where('is_active', true)->latest()->take(3)->get();
        $spotlightUsers = User::where('role', '!=', 'unverified')->latest()->take(4)->get();
    } catch (\Throwable $e) {
        $stats = [
            'users_count'         => 0,
            'announcements_count' => 0,
            'job_postings_count'  => 0,
            'applications_count'  => 0,
        ];
        $latestJobs = collect();
        $latestAnnouncements = collect();
        $spotlightUsers = collect();
    }

    return view('welcome', compact('stats', 'latestJobs', 'latestAnnouncements', 'spotlightUsers'));
});

// 2. Adım: Sabit hello rotası
Route::get('/hello', function () {
    return 'Hello, world!';
});

// 3. Adım: Dinamik isim parametreli hello rotası
Route::get('/hello/{name}', function ($name) {
    return 'Hello, ' . ucfirst($name) . '!';
});

// 4. Adım: İki sayıyı toplayan dinamik sum rotası
Route::get('/sum/{number1}/{number2}', function ($number1, $number2) {
    return (string) ($number1 + $number2);
});

// 6. Adım: Temporary About Page
Route::get('/about', function () {
    return view('about');
});

// Interactive Geoapify Event & Campus Map Page
Route::get('/locations', function () {
    return view('locations.index');
})->name('locations.index');

// 7. Adım: Production-Ready Health Check (App + Database)
Route::get('/api/health', function () {
    $dbOk = true;
    try {
        \Illuminate\Support\Facades\DB::connection()->getPdo();
    } catch (\Throwable $e) {
        $dbOk = false;
    }

    return response()->json([
        'status'    => $dbOk ? 'ok' : 'degraded',
        'env'       => config('app.env'),
        'database'  => $dbOk ? 'connected' : 'unreachable',
        'timestamp' => now()->toIso8601String(),
    ], $dbOk ? 200 : 503);
});

/* -------------------------------------------------------------------------- */
/*       Geoapify Location Geocoding & Map Tile Proxy (Server-Only Key)       */
/* -------------------------------------------------------------------------- */
Route::get('/api/locations/geocode', function (Request $request, \App\Services\LocationService $locationService) {
    $text = (string) $request->query('text', '');
    $lang = (string) $request->query('lang', 'en');
    $data = $locationService->resolveEventLocation($text, $lang);

    $status = $data['available']
        ? 200
        : match ($data['error_code'] ?? null) {
            'invalid_input' => 422,
            'auth_error'    => 401,
            'rate_limited'  => 429,
            default         => 503,
        };

    return response()->json($data, $status);
})->middleware('throttle:30,1')->name('api.locations.geocode');

Route::get('/api/maps/tile/{style}/{z}/{x}/{y}.png', function (string $style, int $z, int $x, int $y, \App\Services\LocationService $locationService) {
    $tile = $locationService->fetchMapTile($style, $z, $x, $y, false);

    if (!$tile['ok']) {
        return response()->json(['success' => false, 'error' => $tile['error']], $tile['status']);
    }

    return response($tile['body'], 200, [
        'Content-Type'  => $tile['content_type'],
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->where(['z' => '[0-9]+', 'x' => '[0-9]+', 'y' => '[0-9]+'])->name('api.maps.tile');

/* -------------------------------------------------------------------------- */
/*       Auth Routes: Register ('unverified'), Login, Logout                  */
/* -------------------------------------------------------------------------- */
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:10,1')->name('register.submit');
Route::post('/api/register', [RegisterController::class, 'register'])->middleware('throttle:10,1')->name('api.register');
Route::get('/login', [RegisterController::class, 'showLoginForm'])->name('login');
Route::post('/login', [RegisterController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
Route::post('/logout', [RegisterController::class, 'logout'])->middleware('auth.portal')->name('logout');

/* -------------------------------------------------------------------------- */
/*       Password Reset Routes (Dispatches Reset Link via Mailtrap)           */
/* -------------------------------------------------------------------------- */
Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:10,1')->name('password.email');
Route::post('/api/forgot-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:10,1')->name('api.password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->middleware('throttle:10,1')->name('password.update');
Route::post('/api/reset-password', [PasswordResetController::class, 'resetPassword'])->middleware('throttle:10,1')->name('api.password.update');

/* -------------------------------------------------------------------------- */
/*       User-Specific Pages (Protected by auth.portal — Own Account Only)    */
/* -------------------------------------------------------------------------- */
Route::prefix('profile')->middleware('auth.portal')->name('profile.')->group(function () {
    Route::get('/dashboard', [ProfileController::class, 'dashboard'])->name('dashboard');
    Route::get('/settings', [ProfileController::class, 'settings'])->name('settings');
    Route::put('/settings', [ProfileController::class, 'updateProfile'])->name('settings.update');
    Route::patch('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::post('/avatar', [ProfileController::class, 'uploadAvatar'])->name('avatar.upload');
    Route::delete('/avatar', [ProfileController::class, 'deleteAvatar'])->name('avatar.delete');
});

/* -------------------------------------------------------------------------- */
/*          Admin Control Panel Routes (Protected by role:admin)              */
/* -------------------------------------------------------------------------- */
Route::prefix('admin')->middleware('role:admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::patch('/users/{id}/role', [AdminController::class, 'updateUserRole'])->name('users.role');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::patch('/applications/{id}/status', [AdminController::class, 'updateApplicationStatus'])->name('applications.status');
    Route::patch('/announcements/{id}/toggle', [AdminController::class, 'toggleAnnouncement'])->name('announcements.toggle');
    Route::delete('/announcements/{id}', [AdminController::class, 'deleteAnnouncement'])->name('announcements.delete');
    Route::delete('/job-postings/{id}', [AdminController::class, 'deleteJobPosting'])->name('jobs.delete');
    Route::post('/mail/test', [AdminController::class, 'sendTestMail'])->name('mail.test');
});

/* -------------------------------------------------------------------------- */
/*                 API User Routes (ApiUserController - JSON CRUD)            */
/* -------------------------------------------------------------------------- */
Route::get('/api/users', [ApiUserController::class, 'index']);
Route::post('/api/users', [ApiUserController::class, 'store']);
Route::get('/api/users/{id}', [ApiUserController::class, 'show']);
Route::put('/api/users/{id}', [ApiUserController::class, 'update']);
Route::patch('/api/users/{id}', [ApiUserController::class, 'update']);
Route::delete('/api/users/{id}', [ApiUserController::class, 'destroy']);
Route::post('/api/users/reset', [ApiUserController::class, 'reset']);

/* -------------------------------------------------------------------------- */
/*                 Web User Routes (UserController - Web CRUD)                */
/* -------------------------------------------------------------------------- */
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/users/create', [UserController::class, 'create'])->middleware('role:admin')->name('users.create');
Route::post('/users', [UserController::class, 'store'])->middleware('role:admin')->name('users.store');
Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
Route::get('/users/{id}/edit', [UserController::class, 'edit'])->middleware('role:admin')->name('users.edit');
Route::put('/users/{id}', [UserController::class, 'update'])->middleware('role:admin')->name('users.update');
Route::delete('/users/{id}', [UserController::class, 'destroy'])->middleware('role:admin')->name('users.destroy');

/* -------------------------------------------------------------------------- */
/*       API Announcement Routes (ApiAnnouncementController - JSON CRUD)      */
/* -------------------------------------------------------------------------- */
Route::get('/api/announcements', [ApiAnnouncementController::class, 'index']);
Route::post('/api/announcements', [ApiAnnouncementController::class, 'store']);
Route::get('/api/announcements/{id}', [ApiAnnouncementController::class, 'show']);
Route::put('/api/announcements/{id}', [ApiAnnouncementController::class, 'update']);
Route::patch('/api/announcements/{id}', [ApiAnnouncementController::class, 'update']);
Route::delete('/api/announcements/{id}', [ApiAnnouncementController::class, 'destroy']);
Route::post('/api/announcements/reset', [ApiAnnouncementController::class, 'reset']);

/* -------------------------------------------------------------------------- */
/*       Web Announcement Routes (AnnouncementController - Web CRUD)          */
/* -------------------------------------------------------------------------- */
Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/announcements/create', [AnnouncementController::class, 'create'])->middleware('role:academics,admin')->name('announcements.create');
Route::post('/announcements', [AnnouncementController::class, 'store'])->middleware('role:academics,admin')->name('announcements.store');
Route::get('/announcements/{id}', [AnnouncementController::class, 'show'])->name('announcements.show');
Route::get('/announcements/{id}/edit', [AnnouncementController::class, 'edit'])->middleware('role:academics,admin')->name('announcements.edit');
Route::put('/announcements/{id}', [AnnouncementController::class, 'update'])->middleware('role:academics,admin')->name('announcements.update');
Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy'])->middleware('role:academics,admin')->name('announcements.destroy');

/* -------------------------------------------------------------------------- */
/*       Web Job Posting Routes (JobPostingController - Web CRUD)             */
/* -------------------------------------------------------------------------- */
Route::get('/job-postings', [JobPostingController::class, 'index'])->name('job-postings.index');
Route::get('/job-postings/create', [JobPostingController::class, 'create'])->middleware('role:alumni,admin')->name('job-postings.create');
Route::post('/job-postings', [JobPostingController::class, 'store'])->middleware('role:alumni,admin')->name('job-postings.store');
Route::get('/job-postings/{id}', [JobPostingController::class, 'show'])->name('job-postings.show');
Route::get('/job-postings/{id}/edit', [JobPostingController::class, 'edit'])->middleware('role:alumni,admin')->name('job-postings.edit');
Route::put('/job-postings/{id}', [JobPostingController::class, 'update'])->middleware('role:alumni,admin')->name('job-postings.update');
Route::delete('/job-postings/{id}', [JobPostingController::class, 'destroy'])->middleware('role:alumni,admin')->name('job-postings.destroy');

/* -------------------------------------------------------------------------- */
/*       Web Application Routes (ApplicationController - Web CRUD)            */
/* -------------------------------------------------------------------------- */
Route::get('/applications', [ApplicationController::class, 'index'])->middleware('role:student,alumni,admin')->name('applications.index');
Route::get('/applications/create', [ApplicationController::class, 'create'])->middleware('role:student,alumni,admin')->name('applications.create');
Route::post('/applications', [ApplicationController::class, 'store'])->middleware('role:student,alumni,admin')->name('applications.store');
Route::get('/applications/{id}', [ApplicationController::class, 'show'])->middleware('role:student,alumni,admin')->name('applications.show');
Route::patch('/applications/{id}/status', [ApplicationController::class, 'updateStatus'])->middleware('role:alumni,admin')->name('applications.status');
Route::delete('/applications/{id}', [ApplicationController::class, 'destroy'])->middleware('role:student,alumni,admin')->name('applications.destroy');

/* -------------------------------------------------------------------------- */
/*       API Job Posting Routes (ApiJobPostingController - Direct & Nested)    */
/* -------------------------------------------------------------------------- */
Route::get('/api/job-postings', [ApiJobPostingController::class, 'index']);
Route::post('/api/job-postings', [ApiJobPostingController::class, 'store']);
Route::get('/api/job-postings/{id}', [ApiJobPostingController::class, 'show']);
Route::put('/api/job-postings/{id}', [ApiJobPostingController::class, 'update']);
Route::patch('/api/job-postings/{id}', [ApiJobPostingController::class, 'update']);
Route::delete('/api/job-postings/{id}', [ApiJobPostingController::class, 'destroy']);

// Nested: JobPosting -> Applications
Route::get('/api/job-postings/{job_posting}/applications', [ApiApplicationController::class, 'byJobPosting']);
Route::post('/api/job-postings/{job_posting}/applications', [ApiApplicationController::class, 'storeForJobPosting']);
Route::get('/api/job-postings/{job_posting}/applications/{application}', [ApiApplicationController::class, 'showNested']);
Route::patch('/api/job-postings/{job_posting}/applications/{application}/status', [ApiApplicationController::class, 'updateStatus']);

/* -------------------------------------------------------------------------- */
/*      API Application Routes (ApiApplicationController - Direct & Nested)   */
/* -------------------------------------------------------------------------- */
Route::get('/api/applications', [ApiApplicationController::class, 'index']);
Route::post('/api/applications', [ApiApplicationController::class, 'store']);
Route::get('/api/applications/{id}', [ApiApplicationController::class, 'show']);
Route::put('/api/applications/{id}', [ApiApplicationController::class, 'update']);
Route::patch('/api/applications/{id}', [ApiApplicationController::class, 'update']);
Route::delete('/api/applications/{id}', [ApiApplicationController::class, 'destroy']);

// Nested: User -> Sub-resources
Route::get('/api/users/{user}/job-postings', [ApiJobPostingController::class, 'byUser']);
Route::post('/api/users/{user}/job-postings', [ApiJobPostingController::class, 'storeForUser']);
Route::get('/api/users/{user}/applications', [ApiApplicationController::class, 'byUser']);
Route::get('/api/users/{user}/applied-jobs', [ApiApplicationController::class, 'appliedJobsByUser']);
Route::get('/api/users/{user}/events', [ApiUserController::class, 'events']);
Route::get('/api/users/{user}/mentees', [ApiUserController::class, 'mentees']);
Route::get('/api/users/{user}/mentors', [ApiUserController::class, 'mentors']);

/* -------------------------------------------------------------------------- */
/*                       Swagger / OpenAPI Dokümantasyonu                     */
/* -------------------------------------------------------------------------- */
// 13. Adım: GET /api/swagger.json (Saf OpenAPI 3.0 JSON Spesifikasyonu)
Route::get('/api/swagger.json', function () {
    return response()->json(SwaggerSpec::get(), 200, [
        'Content-Type' => 'application/json; charset=utf-8'
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
});

// 14. Adım: GET /api/swagger (Tarayıcıda Swagger UI, Postman ve API istemcilerinde OpenAPI JSON)
Route::get('/api/swagger', function (Request $request) {
    $format = $request->query('format');
    $accept = $request->header('Accept', '');

    // Tarayıcı istekleri 'text/html' içerir.
    // Postman ve API araçları ise default olarak '*/*' veya 'application/json' gönderir.
    $isBrowser = str_contains($accept, 'text/html') && $format !== 'json';

    if ($format === 'html' || $isBrowser) {
        return view('swagger', ['spec' => SwaggerSpec::get()]);
    }

    return response()->json(SwaggerSpec::get(), 200, [
        'Content-Type' => 'application/json; charset=utf-8'
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
});

// 5xx Guardian Test Web Route (disabled in production)
Route::get('/test-500', function () {
    abort_if(app()->isProduction(), 404);
    throw new \RuntimeException('Critical system component failed to respond: database connection pool exhausted.');
});

/* -------------------------------------------------------------------------- */
/*             Generic 404 Error Page & Fallback Redirection                  */
/* -------------------------------------------------------------------------- */
// Generic 404 Error Page Route
Route::get('/404', function (Request $request) {
    $request->attributes->set('logged_to_error_log', true);
    $reason = $request->query('reason') ?? session('reason') ?? 'The requested page or resource could not be found on this server.';
    $path = $request->query('invalid_path') ?? session('invalid_path') ?? '/' . ltrim($request->path(), '/');
    $method = $request->query('method') ?? session('method') ?? 'GET';
    $timestamp = date('Y-m-d H:i:s');

    return response()->view('errors.404', [
        'reason'    => $reason,
        'path'      => $path,
        'method'    => $method,
        'timestamp' => $timestamp,
    ], 404, [
        'Content-Type'   => 'text/html; charset=utf-8',
        'X-Guardian-404' => 'Protected',
    ]);
})->name('errors.404');

// Fallback Route: Intercepts all unmatched web requests and redirects to /404
Route::fallback(function (Request $request) {
    $path = '/' . ltrim($request->path(), '/');
    $method = strtoupper($request->method());

    // API or JSON requests must receive structured JSON, not redirects
    if ($request->is('api/*') || $request->expectsJson()) {
        $reason = "The API endpoint '{$method} {$path}' does not exist. Please check /api/swagger for valid endpoints.";
        return Guardian404Middleware::render404($request, $reason);
    }

    $reason = "The requested page '{$method} {$path}' was not found on this server. Please verify the URL or return to the main dashboard.";
    return Guardian404Middleware::render404($request, $reason);
});
