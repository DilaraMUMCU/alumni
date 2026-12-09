<?php

namespace App\Services;

use App\Models\JobPosting;
use App\Models\User;
use App\OutServices\MailtrapMailService;

/**
 * MailService (Service Layer)
 *
 * Orchestrates domain-level email notifications and delegates outbound
 * HTTP delivery to the MailtrapMailService OutService adapter.
 */
class MailService
{
    public function __construct(
        protected MailtrapMailService $mailtrap
    ) {}

    /**
     * Send an onboarding welcome email when a first-time user registers as 'unverified'.
     */
    public function sendWelcomeEmail(User $user): array
    {
        $subject = 'Istanbul University Alumni Portal — Registration Received';
        $text = "Hello {$user->name},\n\n"
            . "Your registration for the Istanbul University Alumni Portal has been completed successfully.\n"
            . "Your account is currently in 'Unverified' status. Once verification is complete, permissions for your assigned role will be activated.\n\n"
            . "Best regards,\nIstanbul University Alumni Portal";

        $html = $this->wrapHtml(
            'Registration Completed Successfully',
            "<p>Hello <strong>" . e($user->name) . "</strong>,</p>"
            . "<p>Welcome to the Istanbul University Alumni Portal. Your initial registration has been received.</p>"
            . "<p style=\"padding: 12px 16px; background: #F7EFE9; border-left: 4px solid #D4AF37; border-radius: 6px;\">"
            . "<strong>Current Status:</strong> Unverified<br>"
            . "Once your account verification is completed, your role-based permissions for job applications, job postings, or announcements will be activated.</p>"
        );

        return $this->mailtrap->send($user->email, $user->name, $subject, $text, $html, 'User Registration');
    }

    /**
     * Send notification when an administrator updates or verifies a user's role.
     */
    public function sendRoleUpdatedEmail(User $user, string $oldRole, string $newRole): array
    {
        $oldLabel = User::formatRoleLabel($oldRole);
        $newLabel = User::formatRoleLabel($newRole);

        $subject = 'Istanbul University Alumni Portal — Your Account Role Has Been Updated';
        $text = "Hello {$user->name},\n\n"
            . "Your portal account role has been updated by an administrator from '{$oldLabel}' to '{$newLabel}'.\n\n"
            . "Best regards,\nIstanbul University Alumni Portal";

        $html = $this->wrapHtml(
            'Your Account Role Has Been Updated',
            "<p>Hello <strong>" . e($user->name) . "</strong>,</p>"
            . "<p>Your system role on the portal has been updated:</p>"
            . "<p style=\"padding: 12px 16px; background: #F7EFE9; border-left: 4px solid #8A1538; border-radius: 6px;\">"
            . "<strong>Previous Role:</strong> " . e($oldLabel) . "<br>"
            . "<strong>New Role:</strong> " . e($newLabel) . "</p>"
        );

        return $this->mailtrap->send($user->email, $user->name, $subject, $text, $html, 'Role Update');
    }

    /**
     * Send confirmation email when a user applies to a job posting.
     */
    public function sendApplicationReceivedEmail(User $user, JobPosting $job): array
    {
        $subject = "Application Received — {$job->title} ({$job->company})";
        $text = "Hello {$user->name},\n\n"
            . "Your application for the '{$job->title}' position at {$job->company} has been recorded successfully.\n\n"
            . "Best regards,\nIstanbul University Alumni Portal";

        $html = $this->wrapHtml(
            'Career Application Received',
            "<p>Hello <strong>" . e($user->name) . "</strong>,</p>"
            . "<p>Your application for the <strong>" . e($job->title) . "</strong> position at <strong>" . e($job->company) . "</strong> has been recorded in the system.</p>"
            . "<p>You can track your application status from your personal dashboard.</p>"
        );

        return $this->mailtrap->send($user->email, $user->name, $subject, $text, $html, 'Job Application');
    }

    /**
     * Send a password reset link email via Mailtrap.
     */
    public function sendPasswordResetEmail(User $user, string $resetUrl, int $expiresMinutes = 60): array
    {
        $subject = 'Istanbul University Alumni Portal — Password Reset Request';
        $text = "Hello {$user->name},\n\n"
            . "We received a password reset request for your account.\n"
            . "You can set a new password by following the link below (this link is valid for {$expiresMinutes} minutes):\n\n"
            . "{$resetUrl}\n\n"
            . "If you did not request a password reset, you can safely ignore this email.\n\n"
            . "Best regards,\nIstanbul University Alumni Portal";

        $html = $this->wrapHtml(
            'Password Reset Request',
            "<p>Hello <strong>" . e($user->name) . "</strong>,</p>"
            . "<p>We received a password reset request for your Istanbul University Alumni Portal account. Click the button below to create a new password:</p>"
            . "<p style=\"text-align: center; margin: 24px 0;\">"
            . "<a href=\"" . e($resetUrl) . "\" style=\"display: inline-block; padding: 12px 26px; background: #8A1538; color: #FFFFFF; text-decoration: none; font-weight: bold; border-radius: 100px;\">Reset My Password</a>"
            . "</p>"
            . "<p style=\"font-size: 12.5px; color: #64748B;\">This link is valid for <strong>{$expiresMinutes} minutes</strong>. If the button does not work, copy and paste the link below into your browser:<br>"
            . "<a href=\"" . e($resetUrl) . "\" style=\"color: #1D4ED8; word-break: break-all;\">" . e($resetUrl) . "</a></p>"
            . "<p style=\"font-size: 12.5px; color: #64748B;\">If you did not request this change, no further action is required.</p>"
        );

        return $this->mailtrap->send($user->email, $user->name, $subject, $text, $html, 'Password Reset');
    }

    /**
     * Send a security confirmation email after a password has been reset.
     */
    public function sendPasswordChangedEmail(User $user): array
    {
        $subject = 'Istanbul University Alumni Portal — Your Password Has Been Updated';
        $text = "Hello {$user->name},\n\n"
            . "Your account password has been updated successfully. You may now sign in with your new password.\n"
            . "If you did not make this change, please contact the portal administrator immediately.\n\n"
            . "Best regards,\nIstanbul University Alumni Portal";

        $html = $this->wrapHtml(
            'Your Password Has Been Updated',
            "<p>Hello <strong>" . e($user->name) . "</strong>,</p>"
            . "<p>Your account password has been changed securely. You can now sign in to the portal using your new password.</p>"
            . "<p style=\"padding: 12px 16px; background: #F7EFE9; border-left: 4px solid #8A1538; border-radius: 6px; font-size: 13px;\">"
            . "If this change was made without your knowledge, please contact the portal administrator immediately.</p>"
        );

        return $this->mailtrap->send($user->email, $user->name, $subject, $text, $html, 'Password Changed');
    }

    /**
     * Send a test email to verify Mailtrap provider connectivity.
     */
    public function sendTestEmail(
        string $toEmail,
        ?string $toName = null,
        ?string $subject = null,
        ?string $message = null
    ): array {
        $finalSubject = $subject ?: 'Mailtrap API Test — Istanbul University Alumni Portal';
        $finalText = $message ?: 'This email was sent to verify the Istanbul University Alumni Portal Mailtrap API integration.';
        $html = $this->wrapHtml(
            'Mailtrap API Integration Test',
            "<p>" . nl2br(e($finalText)) . "</p>"
        );

        return $this->mailtrap->send($toEmail, $toName, $finalSubject, $finalText, $html, 'Integration Test');
    }

    /**
     * Return provider status summary for diagnostics / admin checks.
     */
    public function providerStatus(): array
    {
        return [
            'provider'   => 'mailtrap',
            'configured' => $this->mailtrap->isConfigured(),
            'mode'       => config('services.mailtrap.use_sandbox', true) ? 'sandbox' : 'live',
            'endpoint'   => $this->mailtrap->resolveEndpoint(),
            'from'       => config('services.mailtrap.from_address'),
        ];
    }

    /**
     * Wrap content in a clean institutional HTML email layout.
     */
    protected function wrapHtml(string $heading, string $bodyHtml): string
    {
        return '<div style="font-family: Arial, Helvetica, sans-serif; max-width: 600px; margin: 0 auto; background: #FBF9F5; border: 1px solid #EBE3D7; border-radius: 12px; overflow: hidden;">'
            . '<div style="background: #0B1B3D; color: #FFFFFF; padding: 20px 24px; border-bottom: 3px solid #D4AF37;">'
            . '<div style="font-size: 12px; letter-spacing: 0.6px; color: #D4AF37; font-weight: bold;">ISTANBUL UNIVERSITY</div>'
            . '<div style="font-size: 18px; font-weight: bold; margin-top: 4px;">' . e($heading) . '</div>'
            . '</div>'
            . '<div style="padding: 24px; color: #1E293B; font-size: 14px; line-height: 1.65; background: #FFFFFF;">'
            . $bodyHtml
            . '<hr style="border: none; border-top: 1px solid #EBE3D7; margin: 24px 0 14px 0;">'
            . '<div style="font-size: 12px; color: #64748B;">Istanbul University Alumni Portal</div>'
            . '</div></div>';
    }
}
