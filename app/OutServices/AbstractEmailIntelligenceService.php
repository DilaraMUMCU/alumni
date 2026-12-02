<?php

namespace App\OutServices;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Server-only client for Abstract Email Reputation (Email Intelligence) API v1.
 *
 * API Reference: https://docs.abstractapi.com/api/email-reputation
 * Endpoint:      https://emailreputation.abstractapi.com/v1/
 * Secret env:    ABSTRACT_EMAIL_REPUTATION_API_KEY
 */
class AbstractEmailIntelligenceService
{
    private const DEFAULT_ENDPOINT = 'https://emailreputation.abstractapi.com/v1/';
    private const TIMEOUT_SECONDS = 10;

    protected ?string $apiKey;
    protected string $endpoint;
    protected int $timeoutSeconds;

    public function __construct(?string $apiKey = null, ?string $endpoint = null, ?int $timeoutSeconds = null)
    {
        $config = config('services.abstract_email_reputation', []);

        $resolvedKey = $apiKey ?? ($config['api_key'] ?? null);
        $this->apiKey = is_string($resolvedKey) && trim($resolvedKey) !== '' ? trim($resolvedKey) : null;
        $this->endpoint = (string) ($endpoint ?? ($config['endpoint'] ?? self::DEFAULT_ENDPOINT));
        $this->timeoutSeconds = (int) ($timeoutSeconds ?? ($config['timeout'] ?? self::TIMEOUT_SECONDS));
    }

    /**
     * Evaluate an email address via Abstract Email Reputation API.
     */
    public function evaluate(string $email): EmailIntelligenceResult
    {
        $normalizedEmail = strtolower(trim($email));

        // 1. Validate input before making any outbound request
        if ($normalizedEmail === '' || strlen($normalizedEmail) > 254 || filter_var($normalizedEmail, FILTER_VALIDATE_EMAIL) === false) {
            return new EmailIntelligenceResult(
                email: $normalizedEmail,
                available: false,
                errorCode: 'invalid_input',
                errorMessage: 'Provided email address is not syntactically valid.',
            );
        }

        // 2. Ensure server-only secret is configured
        if ($this->apiKey === null) {
            Log::warning('[AbstractEmailIntelligence] ABSTRACT_EMAIL_REPUTATION_API_KEY is not configured.');

            return new EmailIntelligenceResult(
                email: $normalizedEmail,
                available: false,
                errorCode: 'not_configured',
                errorMessage: 'Abstract Email Reputation API key is not configured.',
            );
        }

        // 3. Execute request with strict 10-second timeout
        try {
            $response = Http::acceptJson()
                ->timeout($this->timeoutSeconds)
                ->connectTimeout(min(5, $this->timeoutSeconds))
                ->get($this->endpoint, [
                    'api_key' => $this->apiKey,
                    'email'   => $normalizedEmail,
                ]);
        } catch (ConnectionException $e) {
            Log::warning('[AbstractEmailIntelligence] Upstream connection or timeout failure.', [
                'email_domain' => $this->extractDomain($normalizedEmail),
            ]);

            return new EmailIntelligenceResult(
                email: $normalizedEmail,
                available: false,
                errorCode: 'timeout',
                errorMessage: 'Abstract Email Reputation request timed out or could not connect.',
            );
        } catch (\Throwable $e) {
            Log::error('[AbstractEmailIntelligence] Unexpected HTTP client failure.', [
                'exception' => $e::class,
            ]);

            return new EmailIntelligenceResult(
                email: $normalizedEmail,
                available: false,
                errorCode: 'upstream_error',
                errorMessage: 'Unexpected error while contacting Abstract Email Reputation API.',
            );
        }

        $status = $response->status();

        // 4. Explicit handling for auth errors, rate limits, and upstream failures
        if ($status === 401 || $status === 403) {
            Log::error('[AbstractEmailIntelligence] Authentication failed with upstream API.', ['status' => $status]);

            return new EmailIntelligenceResult(
                email: $normalizedEmail,
                available: false,
                errorCode: 'auth_error',
                errorMessage: 'Abstract Email Reputation API authentication failed.',
            );
        }

        if ($status === 429) {
            Log::warning('[AbstractEmailIntelligence] Rate limit exceeded (HTTP 429).');

            return new EmailIntelligenceResult(
                email: $normalizedEmail,
                available: false,
                errorCode: 'rate_limited',
                errorMessage: 'Abstract Email Reputation API rate limit exceeded.',
            );
        }

        if ($status === 400 || $status === 422) {
            return new EmailIntelligenceResult(
                email: $normalizedEmail,
                available: false,
                errorCode: 'invalid_input',
                errorMessage: 'Abstract Email Reputation API rejected the email parameter.',
            );
        }

        if (!$response->successful()) {
            Log::error('[AbstractEmailIntelligence] Upstream API returned failure status.', ['status' => $status]);

            return new EmailIntelligenceResult(
                email: $normalizedEmail,
                available: false,
                errorCode: 'upstream_error',
                errorMessage: "Abstract Email Reputation API returned HTTP {$status}.",
            );
        }

        $payload = $response->json();
        if (!is_array($payload)) {
            return new EmailIntelligenceResult(
                email: $normalizedEmail,
                available: false,
                errorCode: 'upstream_error',
                errorMessage: 'Abstract Email Reputation API returned an invalid JSON payload.',
            );
        }

        $deliverability = is_array($payload['email_deliverability'] ?? null) ? $payload['email_deliverability'] : [];
        $quality = is_array($payload['email_quality'] ?? null) ? $payload['email_quality'] : [];

        return new EmailIntelligenceResult(
            email: is_string($payload['email_address'] ?? null) ? $payload['email_address'] : $normalizedEmail,
            available: true,
            deliverabilityStatus: $this->nullableString($deliverability['status'] ?? null),
            statusDetail: $this->nullableString($deliverability['status_detail'] ?? null),
            isFormatValid: $this->nullableBool($deliverability['is_format_valid'] ?? null),
            isSmtpValid: $this->nullableBool($deliverability['is_smtp_valid'] ?? null),
            isMxValid: $this->nullableBool($deliverability['is_mx_valid'] ?? null),
            isDisposable: $this->nullableBool($quality['is_disposable'] ?? null),
            isFreeEmail: $this->nullableBool($quality['is_free_email'] ?? null),
            isRole: $this->nullableBool($quality['is_role'] ?? null),
            qualityScore: $this->nullableFloat($quality['score'] ?? null),
        );
    }

    private function nullableBool(mixed $value): ?bool
    {
        return is_bool($value) ? $value : null;
    }

    private function nullableString(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }
        $trimmed = trim($value);
        return $trimmed !== '' ? $trimmed : null;
    }

    private function nullableFloat(mixed $value): ?float
    {
        return is_numeric($value) ? (float) $value : null;
    }

    private function extractDomain(string $email): string
    {
        $pos = strrpos($email, '@');
        return $pos !== false ? substr($email, $pos + 1) : '';
    }
}
