<?php

namespace App\OutServices;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * GeoapifyLocationService (OutServices Layer — External Geocoding & Map Tiles Provider)
 *
 * Implements Geoapify Forward Geocoding API v1.1.2 and Map Tiles API v1.1.1:
 * - Forward Geocoding: GET https://api.geoapify.com/v1/geocode/search
 * - Map Tiles:         GET https://maps.geoapify.com/v1/tile/{style}/{z}/{x}/{y}[@2x].png
 * - Auth:              Server-to-server `x-api-key` HTTP header (never logged in URLs)
 */
class GeoapifyLocationService
{
    public const ALLOWED_STYLES = [
        'osm-carto',
        'carto',
        'dark-matter',
        'klokantech-basic',
        'osm-bright',
        'toner',
        'toner-grey',
        'osm-liberty',
        'maptiler-3d',
        'positron',
        'dark-matter-brown',
        'dark-matter-dark-grey',
        'dark-matter-dark-purple',
        'dark-matter-purple-roads',
        'dark-matter-yellow-roads',
        'osm-bright-grey',
        'osm-bright-smooth',
        'positron-blue',
        'positron-red',
    ];

    private const STRUCTURED_KEYS = ['name', 'housenumber', 'street', 'postcode', 'city', 'state', 'country'];
    private const DEFAULT_GEOCODE_BASE = 'https://api.geoapify.com/v1';
    private const DEFAULT_MAPS_BASE = 'https://maps.geoapify.com/v1';
    private const DEFAULT_TIMEOUT = 10;

    protected ?string $apiKey;
    protected string $geocodeBaseUrl;
    protected string $mapsBaseUrl;
    protected string $defaultStyle;
    protected int $timeoutSeconds;

    public function __construct(
        ?string $apiKey = null,
        ?string $geocodeBaseUrl = null,
        ?string $mapsBaseUrl = null,
        ?int $timeoutSeconds = null
    ) {
        $config = config('services.geoapify', []);

        $resolvedKey = $apiKey ?? ($config['api_key'] ?? null);
        $this->apiKey = is_string($resolvedKey) && trim($resolvedKey) !== '' ? trim($resolvedKey) : null;
        $this->geocodeBaseUrl = rtrim((string) ($geocodeBaseUrl ?? ($config['geocode_base_url'] ?? self::DEFAULT_GEOCODE_BASE)), '/');
        $this->mapsBaseUrl = rtrim((string) ($mapsBaseUrl ?? ($config['maps_base_url'] ?? self::DEFAULT_MAPS_BASE)), '/');
        $this->defaultStyle = (string) ($config['default_style'] ?? 'osm-bright');
        $this->timeoutSeconds = (int) ($timeoutSeconds ?? ($config['timeout'] ?? self::DEFAULT_TIMEOUT));
    }

    public function isConfigured(): bool
    {
        return $this->apiKey !== null;
    }

    /**
     * Forward geocode a free-form address query (GET /geocode/search?text=...).
     *
     * @param  array<string, mixed>  $options  Optional: lang, limit (1..100), type, countrycodes
     */
    public function forwardGeocode(string $text, array $options = []): GeocodingResult
    {
        $cleanText = trim($text);

        if ($cleanText === '' || mb_strlen($cleanText) > 1024) {
            return new GeocodingResult(
                query: $cleanText,
                available: false,
                errorCode: 'invalid_input',
                errorMessage: 'Address text must be between 1 and 1024 characters.',
            );
        }

        $params = array_merge(['text' => $cleanText], $this->buildCommonOptions($options));

        return $this->executeGeocodeRequest($cleanText, $params);
    }

    /**
     * Forward geocode using structured address parameters (never combined with 'text').
     *
     * @param  array<string, string> $address  Keys: name, housenumber, street, postcode, city, state, country
     * @param  array<string, mixed>  $options  Optional: lang, limit (1..100), type, countrycodes
     */
    public function forwardGeocodeStructured(array $address, array $options = []): GeocodingResult
    {
        $structured = [];
        foreach (self::STRUCTURED_KEYS as $key) {
            if (!empty($address[$key]) && is_string($address[$key])) {
                $val = trim($address[$key]);
                if ($val !== '' && mb_strlen($val) <= 1024) {
                    $structured[$key] = $val;
                }
            }
        }

        $queryLabel = implode(', ', array_values($structured));

        if (empty($structured)) {
            return new GeocodingResult(
                query: '',
                available: false,
                errorCode: 'invalid_input',
                errorMessage: 'At least one structured address field (name, street, city, postcode, country, etc.) is required.',
            );
        }

        $params = array_merge($structured, $this->buildCommonOptions($options));

        return $this->executeGeocodeRequest($queryLabel, $params);
    }

    /**
     * Fetch a raster PNG map tile from Geoapify Map Tiles API (server-side proxy).
     *
     * @return array{ok: bool, status: int, content_type: ?string, body: ?string, error: ?string}
     */
    public function fetchMapTile(string $style, int $z, int $x, int $y, bool $retina = false): array
    {
        if (!in_array($style, self::ALLOWED_STYLES, true)) {
            return ['ok' => false, 'status' => 400, 'content_type' => null, 'body' => null, 'error' => 'Unsupported Geoapify map style.'];
        }

        if ($z < 0 || $z > 20) {
            return ['ok' => false, 'status' => 400, 'content_type' => null, 'body' => null, 'error' => 'Zoom level z must be between 0 and 20.'];
        }

        $maxCoord = (1 << $z) - 1;
        if ($x < 0 || $x > $maxCoord || $y < 0 || $y > $maxCoord) {
            return ['ok' => false, 'status' => 400, 'content_type' => null, 'body' => null, 'error' => "Tile coordinates x/y must be within [0, {$maxCoord}]."];
        }

        if (!$this->isConfigured()) {
            return ['ok' => false, 'status' => 503, 'content_type' => null, 'body' => null, 'error' => 'GEOAPIFY_API_KEY is not configured.'];
        }

        $suffix = $retina ? '@2x.png' : '.png';
        $url = "{$this->mapsBaseUrl}/tile/{$style}/{$z}/{$x}/{$y}{$suffix}";

        try {
            $response = Http::withHeaders(['x-api-key' => $this->apiKey])
                ->timeout($this->timeoutSeconds)
                ->get($url);

            if ($response->successful()) {
                return [
                    'ok'           => true,
                    'status'       => 200,
                    'content_type' => $response->header('Content-Type') ?: 'image/png',
                    'body'         => $response->body(),
                    'error'        => null,
                ];
            }

            return [
                'ok'           => false,
                'status'       => $response->status(),
                'content_type' => null,
                'body'         => null,
                'error'        => "Geoapify Map Tiles API returned HTTP {$response->status()}.",
            ];
        } catch (\Throwable $e) {
            Log::warning('[GeoapifyLocationService] Map tile fetch failed.', ['exception' => $e::class]);

            return [
                'ok'           => false,
                'status'       => 502,
                'content_type' => null,
                'body'         => null,
                'error'        => 'Failed to fetch map tile from Geoapify.',
            ];
        }
    }

    /**
     * Safe configuration diagnostics (never exposes API key).
     *
     * @return array<string, mixed>
     */
    public function providerStatus(): array
    {
        return [
            'provider'         => 'geoapify',
            'configured'       => $this->isConfigured(),
            'geocode_endpoint' => $this->geocodeBaseUrl . '/geocode/search',
            'maps_base_url'    => $this->mapsBaseUrl,
            'default_style'    => $this->defaultStyle,
        ];
    }

    /**
     * @param  array<string, mixed>  $params
     */
    protected function executeGeocodeRequest(string $queryLabel, array $params): GeocodingResult
    {
        if (!$this->isConfigured()) {
            Log::warning('[GeoapifyLocationService] GEOAPIFY_API_KEY is not configured.');

            return new GeocodingResult(
                query: $queryLabel,
                available: false,
                errorCode: 'not_configured',
                errorMessage: 'Geoapify API key is not configured.',
            );
        }

        $params['format'] = 'json';
        $endpoint = $this->geocodeBaseUrl . '/geocode/search';

        try {
            // Use x-api-key header per Geoapify OpenAPI server-to-server security recommendation
            $response = Http::acceptJson()
                ->withHeaders(['x-api-key' => $this->apiKey])
                ->timeout($this->timeoutSeconds)
                ->connectTimeout(min(5, $this->timeoutSeconds))
                ->get($endpoint, $params);
        } catch (ConnectionException $e) {
            Log::warning('[GeoapifyLocationService] Upstream geocoding timeout or connection error.');

            return new GeocodingResult(
                query: $queryLabel,
                available: false,
                errorCode: 'timeout',
                errorMessage: 'Geoapify Geocoding API request timed out or could not connect.',
            );
        } catch (\Throwable $e) {
            Log::error('[GeoapifyLocationService] Unexpected HTTP error.', ['exception' => $e::class]);

            return new GeocodingResult(
                query: $queryLabel,
                available: false,
                errorCode: 'upstream_error',
                errorMessage: 'Unexpected error while contacting Geoapify Geocoding API.',
            );
        }

        $status = $response->status();

        if ($status === 401 || $status === 403) {
            Log::error('[GeoapifyLocationService] Authentication failed with Geoapify.', ['status' => $status]);

            return new GeocodingResult(
                query: $queryLabel,
                available: false,
                errorCode: 'auth_error',
                errorMessage: 'Geoapify API authentication failed.',
            );
        }

        if ($status === 429) {
            Log::warning('[GeoapifyLocationService] Geoapify rate limit or quota exceeded (HTTP 429).');

            return new GeocodingResult(
                query: $queryLabel,
                available: false,
                errorCode: 'rate_limited',
                errorMessage: 'Geoapify API rate limit or quota exceeded.',
            );
        }

        if ($status === 400 || $status === 422) {
            return new GeocodingResult(
                query: $queryLabel,
                available: false,
                errorCode: 'invalid_input',
                errorMessage: 'Geoapify API rejected the geocoding parameters.',
            );
        }

        if (!$response->successful()) {
            Log::error('[GeoapifyLocationService] Upstream failure.', ['status' => $status]);

            return new GeocodingResult(
                query: $queryLabel,
                available: false,
                errorCode: 'upstream_error',
                errorMessage: "Geoapify Geocoding API returned HTTP {$status}.",
            );
        }

        $payload = $response->json();
        $rawResults = is_array($payload['results'] ?? null) ? $payload['results'] : [];

        $matches = [];
        foreach ($rawResults as $item) {
            if (!is_array($item)) {
                continue;
            }
            $matches[] = [
                'formatted'    => $this->nullableString($item['formatted'] ?? null),
                'name'         => $this->nullableString($item['name'] ?? null),
                'city'         => $this->nullableString($item['city'] ?? null),
                'state'        => $this->nullableString($item['state'] ?? null),
                'country'      => $this->nullableString($item['country'] ?? null),
                'country_code' => $this->nullableString($item['country_code'] ?? null),
                'postcode'     => $this->nullableString($item['postcode'] ?? null),
                'lat'          => $this->nullableFloat($item['lat'] ?? null),
                'lon'          => $this->nullableFloat($item['lon'] ?? null),
                'place_id'     => $this->nullableString($item['place_id'] ?? null),
                'result_type'  => $this->nullableString($item['result_type'] ?? null),
                'confidence'   => $this->nullableFloat($item['rank']['confidence'] ?? null),
            ];
        }

        $top = $matches[0] ?? null;

        return new GeocodingResult(
            query: $queryLabel,
            available: true,
            formatted: $top['formatted'] ?? null,
            name: $top['name'] ?? null,
            city: $top['city'] ?? null,
            state: $top['state'] ?? null,
            country: $top['country'] ?? null,
            countryCode: $top['country_code'] ?? null,
            postcode: $top['postcode'] ?? null,
            lat: $top['lat'] ?? null,
            lon: $top['lon'] ?? null,
            placeId: $top['place_id'] ?? null,
            resultType: $top['result_type'] ?? null,
            confidence: $top['confidence'] ?? null,
            matches: $matches,
        );
    }

    /**
     * @param  array<string, mixed>  $options
     * @return array<string, mixed>
     */
    protected function buildCommonOptions(array $options): array
    {
        $query = [];

        if (!empty($options['lang']) && is_string($options['lang'])) {
            $query['lang'] = strtolower(trim($options['lang']));
        }

        if (isset($options['limit'])) {
            $limit = (int) $options['limit'];
            $query['limit'] = max(1, min(100, $limit));
        } else {
            $query['limit'] = 5;
        }

        if (!empty($options['type']) && is_string($options['type'])) {
            $query['type'] = trim($options['type']);
        }

        if (!empty($options['countrycodes'])) {
            $query['filter'] = is_array($options['countrycodes'])
                ? 'countrycode:' . implode(',', array_map('strtolower', $options['countrycodes']))
                : 'countrycode:' . strtolower(trim((string) $options['countrycodes']));
        }

        return $query;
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
}
