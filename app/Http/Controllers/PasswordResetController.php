<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\MailService;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * PasswordResetController
 *
 * Handles Forgot Password & Reset Password workflows using MailService -> Mailtrap.
 */
class PasswordResetController extends Controller
{
    private const TOKEN_EXPIRE_MINUTES = 60;

    /**
     * Display the "Forgot Password" request form (GET /forgot-password).
     */
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Generate a secure reset token and dispatch reset email via Mailtrap (POST /forgot-password).
     */
    public function sendResetLink(Request $request, MailService $mailService)
    {
        $this->ensurePasswordResetTableReady();

        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.required' => 'Email address is required.',
            'email.email'    => 'Please enter a valid email address.',
            'email.exists'   => 'No registered user was found with this email address.',
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::where('email', $email)->firstOrFail();

        $plainToken = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token'      => Hash::make($plainToken),
                'created_at' => now(),
            ]
        );

        $resetUrl = url('/reset-password/' . $plainToken . '?email=' . urlencode($email));
        $mailResult = $mailService->sendPasswordResetEmail($user, $resetUrl, self::TOKEN_EXPIRE_MINUTES);

        $isApi = $request->wantsJson() || $request->isJson() || $request->is('api/*');
        if ($isApi) {
            return response()->json([
                'success'         => (bool) ($mailResult['sent'] ?? false),
                'message'         => ($mailResult['sent'] ?? false)
                    ? 'A password reset link has been sent to your email address.'
                    : 'Failed to send password reset email: ' . ($mailResult['error'] ?? 'Mail provider error'),
                'mail_dispatched' => (bool) ($mailResult['sent'] ?? false),
                'mail'            => $mailResult,
            ], ($mailResult['sent'] ?? false) ? 200 : 422);
        }

        if (!($mailResult['sent'] ?? false)) {
            return back()
                ->withInput()
                ->with('error', 'Failed to send password reset email: ' . ($mailResult['error'] ?? 'Please check your Mailtrap configuration.'));
        }

        return back()->with(
            'success',
            "A password reset link has been sent to '{$email}'. Please check your inbox."
        );
    }

    /**
     * Display the password reset form for a given token (GET /reset-password/{token}).
     */
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    /**
     * Validate the token and update the user's password (POST /reset-password).
     */
    public function resetPassword(Request $request, MailService $mailService)
    {
        $this->ensurePasswordResetTableReady();

        $validated = $request->validate([
            'token'    => ['required', 'string'],
            'email'    => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'token.required'     => 'Invalid password reset link.',
            'email.required'     => 'Email address is required.',
            'email.exists'       => 'No registered user was found with this email address.',
            'password.required'  => 'New password is required.',
            'password.min'       => 'Your new password must be at least 8 characters long.',
            'password.confirmed' => 'New password and password confirmation do not match.',
        ]);

        $email = strtolower(trim($validated['email']));
        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        $isExpired = !$record
            || empty($record->created_at)
            || Carbon::parse($record->created_at)->addMinutes(self::TOKEN_EXPIRE_MINUTES)->isPast();

        $isValidToken = $record && !$isExpired && Hash::check($validated['token'], $record->token);

        if (!$isValidToken) {
            if ($request->wantsJson() || $request->isJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'The password reset link is invalid or has expired.',
                ], 422);
            }

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'The password reset link is invalid or has expired. Please submit a new reset request.');
        }

        $user = User::where('email', $email)->firstOrFail();
        $user->password = Hash::make($validated['password']);
        $user->save();

        DB::table('password_reset_tokens')->where('email', $email)->delete();

        $mailResult = $mailService->sendPasswordChangedEmail($user);

        if ($request->wantsJson() || $request->isJson() || $request->is('api/*')) {
            return response()->json([
                'success'         => true,
                'message'         => 'Your password has been updated successfully.',
                'mail_dispatched' => (bool) ($mailResult['sent'] ?? false),
            ]);
        }

        return redirect('/login')->with('success', 'Your password has been reset successfully. You may now sign in with your new password.');
    }

    /**
     * Idempotently ensure the password_reset_tokens table exists.
     */
    protected function ensurePasswordResetTableReady(): void
    {
        try {
            if (!Schema::hasTable('password_reset_tokens')) {
                Schema::create('password_reset_tokens', function (Blueprint $table) {
                    $table->string('email')->primary();
                    $table->string('token');
                    $table->timestamp('created_at')->nullable();
                });
            }
        } catch (\Throwable $e) {
            // Allow standard query lifecycle to proceed
        }
    }
}
