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
            'email.required' => 'E-posta adresi zorunludur.',
            'email.email'    => 'Lütfen geçerli bir e-posta adresi giriniz.',
            'email.exists'   => 'Bu e-posta adresi ile sistemde kayıtlı bir kullanıcı bulunamadı.',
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
                    ? 'Şifre sıfırlama bağlantısı e-posta adresinize gönderildi.'
                    : 'Şifre sıfırlama e-postası gönderilemedi: ' . ($mailResult['error'] ?? 'Mail sağlayıcı hatası'),
                'mail_dispatched' => (bool) ($mailResult['sent'] ?? false),
                'mail'            => $mailResult,
            ], ($mailResult['sent'] ?? false) ? 200 : 422);
        }

        if (!($mailResult['sent'] ?? false)) {
            return back()
                ->withInput()
                ->with('error', 'Şifre sıfırlama e-postası gönderilemedi: ' . ($mailResult['error'] ?? 'Lütfen Mailtrap ayarlarını kontrol ediniz.'));
        }

        return back()->with(
            'success',
            "Şifre sıfırlama bağlantısı '{$email}' adresine gönderildi. Lütfen gelen kutunuzu kontrol ediniz."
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
            'token.required'     => 'Geçersiz şifre sıfırlama bağlantısı.',
            'email.required'     => 'E-posta adresi zorunludur.',
            'email.exists'       => 'Bu e-posta adresi ile kayıtlı kullanıcı bulunamadı.',
            'password.required'  => 'Yeni şifre alanı zorunludur.',
            'password.min'       => 'Yeni şifreniz en az 8 karakter olmalıdır.',
            'password.confirmed' => 'Yeni şifre ve şifre tekrarı birbiriyle eşleşmiyor.',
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
                    'message' => 'Şifre sıfırlama bağlantısı geçersiz veya süresi dolmuş.',
                ], 422);
            }

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Şifre sıfırlama bağlantısı geçersiz veya süresi dolmuş. Lütfen yeni bir sıfırlama talebi oluşturun.');
        }

        $user = User::where('email', $email)->firstOrFail();
        $user->password = Hash::make($validated['password']);
        $user->save();

        DB::table('password_reset_tokens')->where('email', $email)->delete();

        $mailResult = $mailService->sendPasswordChangedEmail($user);

        if ($request->wantsJson() || $request->isJson() || $request->is('api/*')) {
            return response()->json([
                'success'         => true,
                'message'         => 'Şifreniz başarıyla güncellendi.',
                'mail_dispatched' => (bool) ($mailResult['sent'] ?? false),
            ]);
        }

        return redirect('/login')->with('success', 'Şifreniz başarıyla sıfırlandı! Yeni şifrenizle giriş yapabilirsiniz.');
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
