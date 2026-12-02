<?php

namespace App\OutServices;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * MailtrapMailService (OutServices Layer — External Mailing Provider)
 *
 * Integrates directly with the official Mailtrap Send Email REST API:
 * - Sandbox Testing API: POST https://sandbox.api.mailtrap.io/api/send/{inbox_id}
 * - Live Sending API:    POST https://send.api.mailtrap.io/api/send
 *
 * Documentation: https://docs.mailtrap.io/api-docs
 */
class MailtrapMailService
{
    protected ?string $apiToken;
    protected bool $useSandbox;
    protected ?string $inboxId;
    protected string $sandboxUrl;
    protected string $sendUrl;
    protected string $fromAddress;
    protected string $fromName;
    protected int $timeout;

    public function __construct()
    {
        $config = config('services.mailtrap', []);

        $this->apiToken    = !empty($config['api_token']) ? (string) $config['api_token'] : null;
        $this->useSandbox  = (bool) ($config['use_sandbox'] ?? true);
        $this->inboxId     = !empty($config['inbox_id']) ? (string) $config['inbox_id'] : null;
        $this->sandboxUrl  = rtrim((string) ($config['sandbox_url'] ?? 'https://sandbox.api.mailtrap.io/api/send'), '/');
        $this->sendUrl     = rtrim((string) ($config['send_url'] ?? 'https://send.api.mailtrap.io/api/send'), '/');
        $this->fromAddress = (string) ($config['from_address'] ?? 'noreply@istanbul.edu.tr');
        $this->fromName    = (string) ($config['from_name'] ?? 'Istanbul Universitesi Mezun Portali');
        $this->timeout     = (int) ($config['timeout'] ?? 15);
    }

    /**
     * Resolve the Mailtrap API endpoint based on sandbox vs. live mode.
     */
    public function resolveEndpoint(): string
    {
        if ($this->useSandbox) {
            return $this->sandboxUrl . '/' . ($this->inboxId ?? '');
        }

        return $this->sendUrl;
    }

    /**
     * Check whether the Mailtrap provider has the required credentials configured.
     */
    public function isConfigured(): bool
    {
        if (empty($this->apiToken)) {
            return false;
        }

        if ($this->useSandbox && empty($this->inboxId)) {
            return false;
        }

        return true;
    }

    /**
     * Send an email via the Mailtrap HTTP API.
     *
     * @param  string       $toEmail   Recipient email address
     * @param  string|null  $toName    Recipient display name
     * @param  string       $subject   Email subject line
     * @param  string       $text      Plain-text email body
     * @param  string|null  $html      Optional HTML email body
     * @param  string       $category  Optional Mailtrap category label
     * @return array<string, mixed>
     */
    public function send(
        string $toEmail,
        ?string $toName,
        string $subject,
        string $text,
        ?string $html = null,
        string $category = 'Portal Notification'
    ): array {
        $mode = $this->useSandbox ? 'sandbox' : 'live';
        $endpoint = $this->resolveEndpoint();

        if (!$this->isConfigured()) {
            $reason = empty($this->apiToken)
                ? 'MAILTRAP_API_TOKEN is not configured in .env.'
                : 'MAILTRAP_INBOX_ID is required when MAILTRAP_USE_SANDBOX=true.';

            Log::warning('[MailtrapMailService] Skipping email dispatch: ' . $reason, [
                'to'       => $toEmail,
                'subject'  => $subject,
                'category' => $category,
                'mode'     => $mode,
            ]);

            return [
                'sent'        => false,
                'provider'    => 'mailtrap',
                'mode'        => $mode,
                'endpoint'    => $endpoint,
                'status'      => 0,
                'message_ids' => [],
                'error'       => $reason,
            ];
        }

        $recipient = ['email' => $toEmail];
        if (!empty($toName)) {
            $recipient['name'] = $toName;
        }

        $payload = [
            'from' => [
                'email' => $this->fromAddress,
                'name'  => $this->fromName,
            ],
            'to'       => [$recipient],
            'subject'  => $subject,
            'text'     => $text,
            'category' => $category,
        ];

        if (!empty($html)) {
            $payload['html'] = $html;
        }

        try {
            $response = Http::withToken($this->apiToken)
                ->acceptJson()
                ->asJson()
                ->timeout($this->timeout)
                ->post($endpoint, $payload);

            $body = $response->json() ?? [];

            if ($response->successful()) {
                Log::info('[MailtrapMailService] Email dispatched successfully.', [
                    'to'          => $toEmail,
                    'subject'     => $subject,
                    'mode'        => $mode,
                    'message_ids' => $body['message_ids'] ?? [],
                ]);

                return [
                    'sent'        => true,
                    'provider'    => 'mailtrap',
                    'mode'        => $mode,
                    'endpoint'    => $endpoint,
                    'status'      => $response->status(),
                    'message_ids' => $body['message_ids'] ?? [],
                    'error'       => null,
                ];
            }

            $errorDetail = is_array($body['errors'] ?? null)
                ? implode('; ', $body['errors'])
                : ($body['message'] ?? $response->body());

            Log::error('[MailtrapMailService] Mailtrap API returned an error.', [
                'status'   => $response->status(),
                'endpoint' => $endpoint,
                'error'    => $errorDetail,
            ]);

            return [
                'sent'        => false,
                'provider'    => 'mailtrap',
                'mode'        => $mode,
                'endpoint'    => $endpoint,
                'status'      => $response->status(),
                'message_ids' => [],
                'error'       => $errorDetail ?: 'Mailtrap API request failed.',
            ];
        } catch (\Throwable $e) {
            Log::error('[MailtrapMailService] HTTP transport exception: ' . $e->getMessage(), [
                'endpoint' => $endpoint,
                'to'       => $toEmail,
            ]);

            return [
                'sent'        => false,
                'provider'    => 'mailtrap',
                'mode'        => $mode,
                'endpoint'    => $endpoint,
                'status'      => 0,
                'message_ids' => [],
                'error'       => $e->getMessage(),
            ];
        }
    }
}
