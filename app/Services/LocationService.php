<?php

namespace App\Services;

use App\OutServices\GeoapifyLocationService;
use App\OutServices\GeocodingResult;

/**
 * LocationService (Service Layer)
 *
 * Orchestrates event venue geocoding and interactive map tile metadata,
 * delegating external API calls to GeoapifyLocationService (OutServices Layer).
 */
class LocationService
{
    public function __construct(
        protected GeoapifyLocationService $geoapify
    ) {}

    /**
     * Geocode a free-form event address or campus venue.
     */
    public function geocodeAddress(string $address, string $lang = 'tr', int $limit = 5): GeocodingResult
    {
        return $this->geoapify->forwardGeocode($address, [
            'lang'  => $lang,
            'limit' => $limit,
        ]);
    }

    /**
     * Resolve an event venue into coordinates + server-proxied map tile URL template.
     *
     * @return array<string, mixed>
     */
    public function resolveEventLocation(string $location, string $lang = 'tr'): array
    {
        $result = $this->geocodeAddress($location, $lang, 3);
        $style = (string) config('services.geoapify.default_style', 'osm-bright');

        return array_merge($result->toArray(), [
            'map' => [
                'style'         => $style,
                'tile_url'      => url("/api/maps/tile/{$style}/{z}/{x}/{y}.png"),
                'attribution'   => 'Powered by Geoapify | © OpenStreetMap contributors',
            ],
        ]);
    }

    /**
     * Fetch a raster PNG map tile via the Geoapify OutService adapter.
     */
    public function fetchMapTile(string $style, int $z, int $x, int $y, bool $retina = false): array
    {
        return $this->geoapify->fetchMapTile($style, $z, $x, $y, $retina);
    }

    /**
     * Return Geoapify configuration diagnostics.
     */
    public function providerStatus(): array
    {
        return $this->geoapify->providerStatus();
    }
}
