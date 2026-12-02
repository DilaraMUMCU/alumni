<?php

namespace App\OutServices;

/**
 * Immutable typed result returned by GeoapifyLocationService.
 * Unknown or unavailable upstream fields are strictly preserved as null.
 */
final readonly class GeocodingResult
{
    /**
     * @param  array<int, array<string, mixed>>  $matches
     */
    public function __construct(
        public string $query,
        public bool $available,
        public ?string $formatted = null,
        public ?string $name = null,
        public ?string $city = null,
        public ?string $state = null,
        public ?string $country = null,
        public ?string $countryCode = null,
        public ?string $postcode = null,
        public ?float $lat = null,
        public ?float $lon = null,
        public ?string $placeId = null,
        public ?string $resultType = null,
        public ?float $confidence = null,
        public array $matches = [],
        public ?string $errorCode = null,
        public ?string $errorMessage = null,
    ) {}

    public function hasCoordinates(): bool
    {
        return $this->available && $this->lat !== null && $this->lon !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'query'         => $this->query,
            'available'     => $this->available,
            'formatted'     => $this->formatted,
            'name'          => $this->name,
            'city'          => $this->city,
            'state'         => $this->state,
            'country'       => $this->country,
            'country_code'  => $this->countryCode,
            'postcode'      => $this->postcode,
            'lat'           => $this->lat,
            'lon'           => $this->lon,
            'place_id'      => $this->placeId,
            'result_type'   => $this->resultType,
            'confidence'    => $this->confidence,
            'matches_count' => count($this->matches),
            'matches'       => $this->matches,
            'error_code'    => $this->errorCode,
            'error_message' => $this->errorMessage,
        ];
    }
}
