<?php

namespace App\OutServices;

/**
 * Immutable typed result returned by AbstractEmailIntelligenceService.
 * Unknown or unavailable upstream fields are strictly preserved as null.
 */
final readonly class EmailIntelligenceResult
{
    public function __construct(
        public string $email,
        public bool $available,
        public ?string $deliverabilityStatus = null,
        public ?string $statusDetail = null,
        public ?bool $isFormatValid = null,
        public ?bool $isSmtpValid = null,
        public ?bool $isMxValid = null,
        public ?bool $isDisposable = null,
        public ?bool $isFreeEmail = null,
        public ?bool $isRole = null,
        public ?float $qualityScore = null,
        public ?string $errorCode = null,
        public ?string $errorMessage = null,
    ) {}

    /**
     * Determine whether registration should be rejected based on verified signals.
     * Never rejects on unknown/unavailable values.
     */
    public function shouldRejectRegistration(): bool
    {
        if (!$this->available) {
            return false;
        }

        if ($this->isDisposable === true) {
            return true;
        }

        if ($this->isFormatValid === false || $this->deliverabilityStatus === 'undeliverable') {
            return true;
        }

        return false;
    }

    /**
     * Serialize to a minimal, API-key-free array representation.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'email'                 => $this->email,
            'available'             => $this->available,
            'deliverability_status' => $this->deliverabilityStatus,
            'status_detail'         => $this->statusDetail,
            'is_format_valid'       => $this->isFormatValid,
            'is_smtp_valid'         => $this->isSmtpValid,
            'is_mx_valid'           => $this->isMxValid,
            'is_disposable'         => $this->isDisposable,
            'is_free_email'         => $this->isFreeEmail,
            'is_role'               => $this->isRole,
            'quality_score'         => $this->qualityScore,
            'error_code'            => $this->errorCode,
            'error_message'         => $this->errorMessage,
        ];
    }
}
