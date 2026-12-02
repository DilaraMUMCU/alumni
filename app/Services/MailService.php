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
        $subject = 'İstanbul Üniversitesi Mezun Portalı — Kaydınız Alındı';
        $text = "Merhaba {$user->name},\n\n"
            . "İstanbul Üniversitesi Mezun ve Kariyer Portalı'na kaydınız başarıyla oluşturuldu.\n"
            . "Hesabınız şu anda 'Doğrulanmamış' (unverified) statüsündedir. Doğrulama aşaması tamamlandığında rolünüze özel yetkiler aktifleşecektir.\n\n"
            . "Saygılarımızla,\nİstanbul Üniversitesi Mezun ve Kariyer Ağı";

        $html = $this->wrapHtml(
            'Kaydınız Başarıyla Oluşturuldu',
            "<p>Merhaba <strong>" . e($user->name) . "</strong>,</p>"
            . "<p>İstanbul Üniversitesi Mezun ve Kariyer Portalı'na hoş geldiniz. İlk kaydınız başarıyla alınmıştır.</p>"
            . "<p style=\"padding: 12px 16px; background: #F7EFE9; border-left: 4px solid #D4AF37; border-radius: 6px;\">"
            . "<strong>Mevcut Statünüz:</strong> Doğrulanmamış (unverified)<br>"
            . "Doğrulama süreci tamamlandığında iş başvurusu, ilan yayınlama veya etkinlik yetkileriniz aktifleşecektir.</p>"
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

        $subject = 'İstanbul Üniversitesi Mezun Portalı — Hesap Rolünüz Güncellendi';
        $text = "Merhaba {$user->name},\n\n"
            . "Portal hesabınızın rolü yönetici tarafından '{$oldLabel}' statüsünden '{$newLabel}' statüsüne güncellendi.\n\n"
            . "Saygılarımızla,\nİstanbul Üniversitesi Mezun ve Kariyer Ağı";

        $html = $this->wrapHtml(
            'Hesap Rolünüz Güncellendi',
            "<p>Merhaba <strong>" . e($user->name) . "</strong>,</p>"
            . "<p>Hesabınızın sistem rolü güncellenmiştir:</p>"
            . "<p style=\"padding: 12px 16px; background: #F7EFE9; border-left: 4px solid #8A1538; border-radius: 6px;\">"
            . "<strong>Önceki Rol:</strong> " . e($oldLabel) . "<br>"
            . "<strong>Yeni Rol:</strong> " . e($newLabel) . "</p>"
        );

        return $this->mailtrap->send($user->email, $user->name, $subject, $text, $html, 'Role Update');
    }

    /**
     * Send confirmation email when a user applies to a job posting.
     */
    public function sendApplicationReceivedEmail(User $user, JobPosting $job): array
    {
        $subject = "Başvurunuz Alındı — {$job->title} ({$job->company})";
        $text = "Merhaba {$user->name},\n\n"
            . "{$job->company} bünyesindeki '{$job->title}' pozisyonuna yaptığınız başvuru başarıyla kaydedildi.\n\n"
            . "Saygılarımızla,\nİstanbul Üniversitesi Kariyer Ağı";

        $html = $this->wrapHtml(
            'Kariyer Başvurunuz Alındı',
            "<p>Merhaba <strong>" . e($user->name) . "</strong>,</p>"
            . "<p><strong>" . e($job->company) . "</strong> kurumundaki <strong>" . e($job->title) . "</strong> ilanına yaptığınız başvuru sisteme kaydedilmiştir.</p>"
            . "<p>Başvuru durumunuzu kişisel aktivite panelinizden takip edebilirsiniz.</p>"
        );

        return $this->mailtrap->send($user->email, $user->name, $subject, $text, $html, 'Job Application');
    }

    /**
     * Send a password reset link email via Mailtrap.
     */
    public function sendPasswordResetEmail(User $user, string $resetUrl, int $expiresMinutes = 60): array
    {
        $subject = 'İstanbul Üniversitesi Mezun Portalı — Şifre Sıfırlama Talebi';
        $text = "Merhaba {$user->name},\n\n"
            . "Hesabınız için bir şifre sıfırlama talebi aldık.\n"
            . "Yeni şifrenizi belirlemek için aşağıdaki bağlantıya tıklayabilirsiniz (bağlantı {$expiresMinutes} dakika geçerlidir):\n\n"
            . "{$resetUrl}\n\n"
            . "Bu talebi siz oluşturmadıysanız bu e-postayı görmezden gelebilirsiniz.\n\n"
            . "Saygılarımızla,\nİstanbul Üniversitesi Mezun ve Kariyer Ağı";

        $html = $this->wrapHtml(
            'Şifre Sıfırlama Talebi',
            "<p>Merhaba <strong>" . e($user->name) . "</strong>,</p>"
            . "<p>İstanbul Üniversitesi Mezun ve Kariyer Portalı hesabınız için bir şifre sıfırlama talebi aldık. Yeni şifrenizi oluşturmak için aşağıdaki butona tıklayabilirsiniz:</p>"
            . "<p style=\"text-align: center; margin: 24px 0;\">"
            . "<a href=\"" . e($resetUrl) . "\" style=\"display: inline-block; padding: 12px 26px; background: #8A1538; color: #FFFFFF; text-decoration: none; font-weight: bold; border-radius: 100px;\">Şifremi Sıfırla</a>"
            . "</p>"
            . "<p style=\"font-size: 12.5px; color: #64748B;\">Bu bağlantı <strong>{$expiresMinutes} dakika</strong> boyunca geçerlidir. Buton çalışmazsa aşağıdaki bağlantıyı tarayıcınıza yapıştırabilirsiniz:<br>"
            . "<a href=\"" . e($resetUrl) . "\" style=\"color: #1D4ED8; word-break: break-all;\">" . e($resetUrl) . "</a></p>"
            . "<p style=\"font-size: 12.5px; color: #64748B;\">Bu talebi siz oluşturmadıysanız herhangi bir işlem yapmanıza gerek yoktur.</p>"
        );

        return $this->mailtrap->send($user->email, $user->name, $subject, $text, $html, 'Password Reset');
    }

    /**
     * Send a security confirmation email after a password has been reset.
     */
    public function sendPasswordChangedEmail(User $user): array
    {
        $subject = 'İstanbul Üniversitesi Mezun Portalı — Şifreniz Güncellendi';
        $text = "Merhaba {$user->name},\n\n"
            . "Hesabınızın şifresi başarıyla güncellendi. Artık yeni şifrenizle giriş yapabilirsiniz.\n"
            . "Bu değişikliği siz yapmadıysanız lütfen derhal sistem yöneticisi ile iletişime geçiniz.\n\n"
            . "Saygılarımızla,\nİstanbul Üniversitesi Mezun ve Kariyer Ağı";

        $html = $this->wrapHtml(
            'Şifreniz Başarıyla Güncellendi',
            "<p>Merhaba <strong>" . e($user->name) . "</strong>,</p>"
            . "<p>Hesabınızın şifresi güvenli bir şekilde değiştirildi. Yeni şifrenizle portala giriş yapabilirsiniz.</p>"
            . "<p style=\"padding: 12px 16px; background: #F7EFE9; border-left: 4px solid #8A1538; border-radius: 6px; font-size: 13px;\">"
            . "Bu işlem bilginiz dışında gerçekleştiyse lütfen derhal portal yöneticisi ile iletişime geçiniz.</p>"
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
        $finalSubject = $subject ?: 'Mailtrap API Test — İstanbul Üniversitesi Mezun Portalı';
        $finalText = $message ?: 'Bu e-posta, İstanbul Üniversitesi Mezun Portalı Mailtrap API entegrasyonunun çalıştığını doğrulamak için gönderilmiştir.';
        $html = $this->wrapHtml(
            'Mailtrap API Entegrasyon Testi',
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
            . '<div style="font-size: 12px; letter-spacing: 0.6px; color: #D4AF37; font-weight: bold;">İSTANBUL ÜNİVERSİTESİ</div>'
            . '<div style="font-size: 18px; font-weight: bold; margin-top: 4px;">' . e($heading) . '</div>'
            . '</div>'
            . '<div style="padding: 24px; color: #1E293B; font-size: 14px; line-height: 1.65; background: #FFFFFF;">'
            . $bodyHtml
            . '<hr style="border: none; border-top: 1px solid #EBE3D7; margin: 24px 0 14px 0;">'
            . '<div style="font-size: 12px; color: #64748B;">İstanbul Üniversitesi Mezun ve Kariyer İletişim Portalı</div>'
            . '</div></div>';
    }
}
