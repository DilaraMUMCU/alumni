<?php

namespace Tests\Unit;

use App\OutServices\AbstractEmailIntelligenceService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AbstractEmailIntelligenceServiceTest extends TestCase
{
    private const ENDPOINT = 'https://emailreputation.abstractapi.com/v1/';

    public function test_returns_typed_result_for_valid_deliverable_email(): void
    {
        Http::fake([
            'emailreputation.abstractapi.com/v1/*' => Http::response([
                'email_address' => 'hello@abstractapi.com',
                'email_deliverability' => [
                    'status'          => 'deliverable',
                    'status_detail'   => 'valid_email',
                    'is_format_valid' => true,
                    'is_smtp_valid'   => true,
                    'is_mx_valid'     => true,
                ],
                'email_quality' => [
                    'score'         => 0.95,
                    'is_disposable' => false,
                    'is_free_email' => false,
                    'is_role'       => true,
                ],
            ], 200),
        ]);

        $service = new AbstractEmailIntelligenceService('fake-test-key', self::ENDPOINT, 10);
        $result = $service->evaluate('hello@abstractapi.com');

        $this->assertTrue($result->available);
        $this->assertSame('hello@abstractapi.com', $result->email);
        $this->assertSame('deliverable', $result->deliverabilityStatus);
        $this->assertSame('valid_email', $result->statusDetail);
        $this->assertTrue($result->isFormatValid);
        $this->assertTrue($result->isSmtpValid);
        $this->assertTrue($result->isMxValid);
        $this->assertFalse($result->isDisposable);
        $this->assertFalse($result->isFreeEmail);
        $this->assertTrue($result->isRole);
        $this->assertSame(0.95, $result->qualityScore);
        $this->assertNull($result->errorCode);
        $this->assertFalse($result->shouldRejectRegistration());
    }

    public function test_flags_disposable_email_for_rejection(): void
    {
        Http::fake([
            'emailreputation.abstractapi.com/v1/*' => Http::response([
                'email_address' => 'throwaway@mailinator.com',
                'email_deliverability' => [
                    'status'          => 'deliverable',
                    'is_format_valid' => true,
                ],
                'email_quality' => [
                    'score'         => 0.12,
                    'is_disposable' => true,
                ],
            ], 200),
        ]);

        $service = new AbstractEmailIntelligenceService('fake-test-key', self::ENDPOINT, 10);
        $result = $service->evaluate('throwaway@mailinator.com');

        $this->assertTrue($result->available);
        $this->assertTrue($result->isDisposable);
        $this->assertTrue($result->shouldRejectRegistration());
    }

    public function test_preserves_unknown_and_missing_fields_as_null(): void
    {
        Http::fake([
            'emailreputation.abstractapi.com/v1/*' => Http::response([
                'email_address' => 'mystery@example.org',
                'email_deliverability' => [
                    'status' => 'unknown',
                ],
                'email_quality' => [],
            ], 200),
        ]);

        $service = new AbstractEmailIntelligenceService('fake-test-key', self::ENDPOINT, 10);
        $result = $service->evaluate('mystery@example.org');

        $this->assertTrue($result->available);
        $this->assertSame('unknown', $result->deliverabilityStatus);
        $this->assertNull($result->isFormatValid);
        $this->assertNull($result->isSmtpValid);
        $this->assertNull($result->isDisposable);
        $this->assertNull($result->qualityScore);
        $this->assertFalse($result->shouldRejectRegistration());
    }

    public function test_rejects_invalid_email_locally_without_outbound_request(): void
    {
        Http::fake();

        $service = new AbstractEmailIntelligenceService('fake-test-key', self::ENDPOINT, 10);
        $result = $service->evaluate('not-a-valid-email');

        $this->assertFalse($result->available);
        $this->assertSame('invalid_input', $result->errorCode);
        Http::assertNothingSent();
    }

    public function test_handles_missing_api_key_without_outbound_request(): void
    {
        Http::fake();

        $service = new AbstractEmailIntelligenceService('', self::ENDPOINT, 10);
        $result = $service->evaluate('hello@abstractapi.com');

        $this->assertFalse($result->available);
        $this->assertSame('not_configured', $result->errorCode);
        Http::assertNothingSent();
    }

    public function test_handles_authentication_error_without_exposing_key(): void
    {
        Http::fake([
            'emailreputation.abstractapi.com/v1/*' => Http::response(['error' => 'Unauthorized'], 401),
        ]);

        $secret = 'super-secret-api-key-123';
        $service = new AbstractEmailIntelligenceService($secret, self::ENDPOINT, 10);
        $result = $service->evaluate('hello@abstractapi.com');

        $this->assertFalse($result->available);
        $this->assertSame('auth_error', $result->errorCode);
        $this->assertStringNotContainsString($secret, (string) $result->errorMessage);
    }

    public function test_handles_rate_limit_error(): void
    {
        Http::fake([
            'emailreputation.abstractapi.com/v1/*' => Http::response(['error' => 'Too Many Requests'], 429),
        ]);

        $service = new AbstractEmailIntelligenceService('fake-test-key', self::ENDPOINT, 10);
        $result = $service->evaluate('hello@abstractapi.com');

        $this->assertFalse($result->available);
        $this->assertSame('rate_limited', $result->errorCode);
    }

    public function test_handles_upstream_server_failure(): void
    {
        Http::fake([
            'emailreputation.abstractapi.com/v1/*' => Http::response(['error' => 'Service Unavailable'], 503),
        ]);

        $service = new AbstractEmailIntelligenceService('fake-test-key', self::ENDPOINT, 10);
        $result = $service->evaluate('hello@abstractapi.com');

        $this->assertFalse($result->available);
        $this->assertSame('upstream_error', $result->errorCode);
    }

    public function test_handles_network_timeout_gracefully(): void
    {
        Http::fake(function () {
            throw new ConnectionException('cURL error 28: Operation timed out after 10000 milliseconds');
        });

        $service = new AbstractEmailIntelligenceService('fake-test-key', self::ENDPOINT, 10);
        $result = $service->evaluate('hello@abstractapi.com');

        $this->assertFalse($result->available);
        $this->assertSame('timeout', $result->errorCode);
        $this->assertFalse($result->shouldRejectRegistration());
    }
}
