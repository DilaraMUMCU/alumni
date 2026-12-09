<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\OutServices\AbstractEmailIntelligenceService;
use App\Services\MailService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

/**
 * RegisterController
 *
 * Handles first-time user registration and assigns the 'unverified' onboarding role.
 * Note: Account verification completion workflow is intentionally deferred;
 * newly registered users remain in the 'unverified' state upon creation.
 */
class RegisterController extends Controller
{
    /**
     * Display the public registration page (GET /register).
     */
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return redirect('/users/' . Auth::id())
                ->with('warning', 'You already have an active session.');
        }

        return view('auth.register');
    }

    /**
     * Handle an incoming first-time registration request (POST /register, POST /api/register).
     */
    public function register(Request $request)
    {
        $this->ensureUsersSchemaReady();

        $isApiRequest = $request->wantsJson() || $request->isJson() || $request->is('api/*');

        $rules = [
            'name'            => ['required', 'string', 'min:2', 'max:191'],
            'email'           => ['required', 'string', 'email', 'max:191', 'unique:users,email'],
            'password'        => ['required', 'string', 'min:8', 'confirmed'],
            'department'      => ['required', 'string', 'max:191'],
            'graduation_year' => ['nullable', 'integer', 'min:1950', 'max:2035'],
            'current_company' => ['nullable', 'string', 'max:191'],
            'job_title'       => ['nullable', 'string', 'max:191'],
            'linkedin_url'    => ['nullable', 'url', 'max:255'],
            'skills'          => ['nullable'],
            'terms'           => $isApiRequest ? ['sometimes', 'accepted'] : ['accepted'],
        ];

        $messages = [
            'name.required'           => 'Full name is required.',
            'name.min'                => 'Full name must be at least 2 characters long.',
            'email.required'          => 'Email address is required.',
            'email.email'             => 'Please enter a valid email address.',
            'email.unique'            => 'An account with this email address is already registered.',
            'password.required'       => 'Password is required.',
            'password.min'            => 'For security, your password must be at least 8 characters long.',
            'password.confirmed'      => 'Password and password confirmation do not match.',
            'department.required'     => 'Faculty / Department is required.',
            'graduation_year.integer' => 'Graduation year must be a valid year.',
            'graduation_year.min'     => 'Graduation year must be 1950 or later.',
            'graduation_year.max'     => 'Graduation year must be 2035 or earlier.',
            'linkedin_url.url'        => 'Please enter a valid LinkedIn profile URL (https://...).',
            'terms.accepted'          => 'You must accept the membership terms and privacy notice to register.',
        ];

        $validated = $request->validate($rules, $messages);

        // Abstract Email Intelligence check (disposable & deliverability filtering)
        $emailCheck = app(AbstractEmailIntelligenceService::class)->evaluate($validated['email']);
        if ($emailCheck->shouldRejectRegistration()) {
            $rejectMessage = $emailCheck->isDisposable === true
                ? 'Temporary or disposable email addresses cannot be used for registration. Please provide a permanent email address.'
                : 'The provided email address does not appear to be deliverable. Please enter a valid email address.';

            if ($isApiRequest) {
                return response()->json([
                    'success'            => false,
                    'message'            => $rejectMessage,
                    'errors'             => ['email' => [$rejectMessage]],
                    'email_intelligence' => $emailCheck->toArray(),
                ], 422);
            }

            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors(['email' => $rejectMessage]);
        }

        // Assign 'admin' if email matches ADMIN_EMAIL env var; otherwise strictly force 'unverified'
        $normalizedEmail = strtolower(trim($validated['email']));
        $configuredAdminEmail = strtolower(trim((string) config('app.admin_email', '')));
        $assignedRole = ($configuredAdminEmail !== '' && $normalizedEmail === $configuredAdminEmail)
            ? User::ROLE_ADMIN
            : User::ROLE_UNVERIFIED;

        $user = User::create([
            'name'            => trim($validated['name']),
            'email'           => $normalizedEmail,
            'password'        => Hash::make($validated['password']),
            'role'            => $assignedRole,
            'department'      => trim($validated['department']),
            'graduation_year' => $validated['graduation_year'] ?? null,
            'current_company' => !empty($validated['current_company']) ? trim($validated['current_company']) : null,
            'job_title'       => !empty($validated['job_title']) ? trim($validated['job_title']) : null,
            'linkedin_url'    => !empty($validated['linkedin_url']) ? trim($validated['linkedin_url']) : null,
            'skills'          => $validated['skills'] ?? null,
        ]);

        // Dispatch onboarding welcome email via MailService -> Mailtrap OutService
        $mailResult = app(MailService::class)->sendWelcomeEmail($user);

        if ($isApiRequest) {
            return response()->json([
                'success'             => true,
                'source'              => 'RegisterController@register',
                'message'             => 'Account registered successfully with unverified status. Verification is pending.',
                'assigned_role'       => User::ROLE_UNVERIFIED,
                'verification_status' => 'pending',
                'mail_dispatched'     => $mailResult['sent'] ?? false,
                'data'                => $user->toArray(),
            ], 201);
        }

        Auth::login($user);
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        $mailNotice = ($mailResult['sent'] ?? false)
            ? " A welcome email has been sent to '{$user->email}'."
            : '';

        return redirect('/users/' . $user->id)->with(
            'success',
            "Your account has been created successfully. As a newly registered member, your account is currently set to 'Unverified' status." . $mailNotice
        );
    }

    /**
     * Display the public login page (GET /login).
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect('/admin')
                : redirect('/users/' . Auth::id());
        }

        return view('auth.login');
    }

    /**
     * Authenticate an existing user (POST /login).
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Email address is required.',
            'email.email'       => 'Please enter a valid email address.',
            'password.required' => 'Password is required.',
        ]);

        $email = strtolower(trim($credentials['email']));

        if (Auth::attempt(['email' => $email, 'password' => $credentials['password']])) {
            if ($request->hasSession()) {
                $request->session()->regenerate();
            }

            /** @var \App\Models\User $user */
            $user = Auth::user();

            if ($request->wantsJson() || $request->isJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Login successful.',
                    'role'    => $user->role,
                    'data'    => $user->toArray(),
                ]);
            }

            if ($user->isAdmin()) {
                return redirect()->intended('/admin')
                    ->with('success', "Welcome back, {$user->name}. You have been redirected to the Admin Panel.");
            }

            return redirect()->intended('/users/' . $user->id)
                ->with('success', "Welcome back, {$user->name}.");
        }

        if ($request->wantsJson() || $request->isJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password.',
            ], 401);
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Invalid email address or password.');
    }

    /**
     * Log out the authenticated user session (POST /logout).
     */
    public function logout(Request $request)
    {
        Auth::logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        if ($request->wantsJson() || $request->isJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Logged out successfully.',
            ]);
        }

        return redirect('/')->with('success', 'You have been signed out securely.');
    }

    /**
     * Idempotently ensure the 'users' table has password, remember_token,
     * and the 'unverified' role enum option even before manual migration runs.
     */
    protected function ensureUsersSchemaReady(): void
    {
        try {
            if (!Schema::hasTable('users')) {
                return;
            }

            $needsPassword = !Schema::hasColumn('users', 'password');
            $needsRemember = !Schema::hasColumn('users', 'remember_token');

            if ($needsPassword || $needsRemember) {
                Schema::table('users', function (Blueprint $table) use ($needsPassword, $needsRemember) {
                    if ($needsPassword) {
                        $table->string('password')->nullable()->after('email');
                    }
                    if ($needsRemember) {
                        $table->rememberToken()->after('skills');
                    }
                });
            }

            if (DB::getDriverName() === 'mysql') {
                $col = DB::selectOne("SHOW COLUMNS FROM `users` LIKE 'role'");
                $type = strtolower((string) ($col->Type ?? ''));
                if ($type !== '' && !str_contains($type, 'unverified')) {
                    DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('unverified', 'student', 'alumni', 'academics', 'admin') NOT NULL DEFAULT 'unverified'");
                }
            }
        } catch (\Throwable $e) {
            // Allow normal validation / query lifecycle to proceed if DB is read-only or mock
        }
    }
}
