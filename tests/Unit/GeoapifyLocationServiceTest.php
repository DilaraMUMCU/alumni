<?php

namespace Tests\Unit;

use App\OutServices\GeoapifyLocationService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GeoapifyLocationServiceTest extends TestCase
{
    public function test_forward_geocodes_address_using_x_api_key_header(): void
    {
        Http::fake([
            'api.geoapify.com/v1/geocode/search*' => Http::response([
                'results' => [
                    [
                        'name'         => 'İstanbul Üniversitesi',
                        'formatted'    => 'İstanbul Üniversitesi, Beyazıt Meydanı, 34452 Fatih/İstanbul, Türkiye',
                        'city'         => 'İstanbul',
                        'state'        => 'İstanbul',
                        'country'      => 'Türkiye',
                        'country_code' => 'tr',
                        'postcode'     => '34452',
                        'lat'          => 41.0117,
                        'lon'          => 28.9639,
                        'place_id'     => 'place_iu_beyazit',
                        'result_type'  => 'amenity',
                        'rank'         => ['confidence' => 0.98],
                    ],
                ],
            ], 200),
        ]);

        $service = new GeoapifyLocationService('fake-geoapify-key');
        $result = $service->forwardGeocode('Beyazıt Meydanı, Fatih, İstanbul', ['lang' => 'tr', 'limit' => 3]);

        $this->assertTrue($result->available);
        $this->assertTrue($result->hasCoordinates());
        $this->assertSame('İstanbul Üniversitesi', $result->name);
        $this->assertSame('İstanbul', $result->city);
        $this->assertSame('tr', $result->countryCode);
        $this->assertSame(41.0117, $result->lat);
        $this->assertSame(28.9639, $result->lon);
        $this->assertSame(0.98, $result->confidence);
        $this->assertNull($result->errorCode);

        Http::assertSent(function (Request $request) {
            return $request->hasHeader('x-api-key', 'fake-geoapify-key')
                && !str_contains($request->url(), 'apiKey=');
        });
    }

    public function test_structured_geocoding_omits_text_parameter(): void
    {
        Http::fake([
            'api.geoapify.com/v1/geocode/search*' => Http::response([
                'results' => [
                    [
                        'formatted' => '200 Larkin Street, San Francisco, CA 94102, United States',
                        'city'      => 'San Francisco',
                        'lat'       => 37.780315,
                        'lon'       => -122.4159922,
                    ],
                ],
            ], 200),
        ]);

        $service = new GeoapifyLocationService('fake-geoapify-key');
        $result = $service->forwardGeocodeStructured([
            'housenumber' => '200',
            'street'      => 'Larkin Street',
            'city'        => 'San Francisco',
        ]);

        $this->assertTrue($result->available);
        $this->assertSame('San Francisco', $result->city);

        Http::assertSent(function (Request $request) {
            return !str_contains($request->url(), 'text=')
                && str_contains($request->url(), 'city=San');
        });
    }

    public function test_rejects_empty_input_without_outbound_request(): void
    {
        Http::fake();

        $service = new GeoapifyLocationService('fake-geoapify-key');
        $result = $service->forwardGeocode('   ');

        $this->assertFalse($result->available);
        $this->assertSame('invalid_input', $result->errorCode);
        Http::assertNothingSent();
    }

    public function test_handles_missing_api_key_without_outbound_request(): void
    {
        Http::fake();

        $service = new GeoapifyLocationService('');
        $result = $service->forwardGeocode('Beyazıt Meydanı, İstanbul');

        $this->assertFalse($result->available);
        $this->assertSame('not_configured', $result->errorCode);
        Http::assertNothingSent();
    }

    public function test_handles_401_auth_error_without_exposing_key(): void
    {
        Http::fake([
            'api.geoapify.com/v1/geocode/search*' => Http::response(['statusCode' => 401, 'message' => 'Invalid apiKey'], 401),
        ]);

        $secret = 'geoapify-super-secret-999';
        $service = new GeoapifyLocationService($secret);
        $result = $service->forwardGeocode('Beyazıt Meydanı, İstanbul');

        $this->assertFalse($result->available);
        $this->assertSame('auth_error', $result->errorCode);
        $this->assertStringNotContainsString($secret, (string) $result->errorMessage);
    }

    public function test_handles_429_rate_limit_and_timeout(): void
    {
        Http::fake([
            'api.geoapify.com/v1/geocode/search*' => Http::response(['statusCode' => 429, 'message' => 'Quota exceeded'], 429),
        ]);

        $service = new GeoapifyLocationService('fake-geoapify-key');
        $rateLimited = $service->forwardGeocode('İstanbul');
        $this->assertSame('rate_limited', $rateLimited->errorCode);

        Http::fake(function () {
            throw new ConnectionException('Connection timed out');
        });

        $timedOut = $service->forwardGeocode('İstanbul');
        $this->assertSame('timeout', $timedOut->errorCode);
    }

    public function test_validates_map_tile_style_and_coordinate_bounds(): void
    {
        Http::fake();

        $service = new GeoapifyLocationService('fake-geoapify-key');

        $badStyle = $service->fetchMapTile('invalid-style', 12, 2200, 1343);
        $this->assertFalse($badStyle['ok']);
        $this->assertSame(400, $badStyle['status']);

        $outOfRange = $service->fetchMapTile('osm-bright', 2, 10, 1);
        $this->assertFalse($outOfRange['ok']);
        $this->assertSame(400, $outOfRange['status']);

        Http::assertNothingSent();
    }
}
