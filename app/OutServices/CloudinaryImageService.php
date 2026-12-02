<?php

namespace App\OutServices;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * CloudinaryImageService (OutServices Layer — External Image & Media Provider)
 *
 * Implements Cloudinary's official Upload REST API with signed SHA-1 authentication:
 * - Upload:  POST https://api.cloudinary.com/v1_1/{cloud_name}/image/upload
 * - Destroy: POST https://api.cloudinary.com/v1_1/{cloud_name}/image/destroy
 *
 * Documentation: https://cloudinary.com/documentation/image_upload_api_reference
 */
class CloudinaryImageService
{
    protected ?string $cloudName = null;
    protected ?string $apiKey = null;
    protected ?string $apiSecret = null;
    protected string $apiBaseUrl;
    protected string $defaultFolder;
    protected int $timeout;

    public function __construct()
    {
        $config = config('services.cloudinary', []);

        // Support single CLOUDINARY_URL=cloudinary://api_key:api_secret@cloud_name
        if (!empty($config['url'])) {
            $parsed = parse_url((string) $config['url']);
            if (is_array($parsed)) {
                $this->cloudName = $parsed['host'] ?? null;
                $this->apiKey    = $parsed['user'] ?? null;
                $this->apiSecret = $parsed['pass'] ?? null;
            }
        }

        // Explicit env vars override CLOUDINARY_URL if provided
        if (!empty($config['cloud_name'])) {
            $this->cloudName = (string) $config['cloud_name'];
        }
        if (!empty($config['api_key'])) {
            $this->apiKey = (string) $config['api_key'];
        }
        if (!empty($config['api_secret'])) {
            $this->apiSecret = (string) $config['api_secret'];
        }

        $this->apiBaseUrl    = rtrim((string) ($config['api_base_url'] ?? 'https://api.cloudinary.com/v1_1'), '/');
        $this->defaultFolder = trim((string) ($config['upload_folder'] ?? 'alumni'), '/');
        $this->timeout       = (int) ($config['timeout'] ?? 30);
    }

    /**
     * Check whether Cloudinary credentials are configured.
     */
    public function isConfigured(): bool
    {
        return !empty($this->cloudName) && !empty($this->apiKey) && !empty($this->apiSecret);
    }

    /**
     * Resolve the Cloudinary Upload API endpoint for a given resource type and action.
     */
    public function resolveEndpoint(string $action = 'upload', string $resourceType = 'image'): string
    {
        return "{$this->apiBaseUrl}/{$this->cloudName}/{$resourceType}/{$action}";
    }

    /**
     * Generate official Cloudinary signed request SHA-1 signature.
     *
     * Rules per Cloudinary Upload API Reference:
     * 1. Exclude 'file', 'cloud_name', 'resource_type', 'api_key', and empty values.
     * 2. Sort remaining parameters alphabetically by key.
     * 3. Join as key=value with '&', append api_secret directly, and SHA-1 hash.
     */
    public function generateSignature(array $params): string
    {
        $excluded = ['file', 'cloud_name', 'resource_type', 'api_key', 'signature'];
        $signable = [];

        foreach ($params as $key => $value) {
            if (in_array($key, $excluded, true) || $value === null || $value === '') {
                continue;
            }

            if (is_bool($value)) {
                $signable[$key] = $value ? 'true' : 'false';
            } elseif (is_array($value)) {
                $signable[$key] = implode(',', $value);
            } else {
                $signable[$key] = (string) $value;
            }
        }

        ksort($signable);

        $parts = [];
        foreach ($signable as $key => $val) {
            $parts[] = "{$key}={$val}";
        }

        $toSign = implode('&', $parts) . $this->apiSecret;

        return sha1($toSign);
    }

    /**
     * Upload an image file (UploadedFile, local path, remote URL, or base64 data URI) to Cloudinary.
     *
     * @param  UploadedFile|string  $file
     * @param  array<string, mixed> $options  Optional Cloudinary upload params (folder, public_id, overwrite, invalidate, tags)
     * @return array<string, mixed>
     */
    public function upload(UploadedFile|string $file, array $options = []): array
    {
        if (!$this->isConfigured()) {
            $reason = 'Cloudinary credentials (CLOUDINARY_CLOUD_NAME, CLOUDINARY_API_KEY, CLOUDINARY_API_SECRET or CLOUDINARY_URL) are not configured in .env.';
            Log::warning('[CloudinaryImageService] ' . $reason);

            return [
                'uploaded'   => false,
                'provider'   => 'cloudinary',
                'secure_url' => null,
                'public_id'  => null,
                'asset_id'   => null,
                'error'      => $reason,
            ];
        }

        $endpoint = $this->resolveEndpoint('upload', 'image');
        $timestamp = time();

        $signedParams = [
            'folder'     => $options['folder'] ?? $this->defaultFolder,
            'timestamp'  => $timestamp,
            'overwrite'  => array_key_exists('overwrite', $options) ? ($options['overwrite'] ? 'true' : 'false') : 'true',
            'invalidate' => array_key_exists('invalidate', $options) ? ($options['invalidate'] ? 'true' : 'false') : 'true',
        ];

        if (!empty($options['public_id'])) {
            $signedParams['public_id'] = (string) $options['public_id'];
        } else {
            $signedParams['unique_filename'] = 'true';
        }

        if (!empty($options['tags'])) {
            $signedParams['tags'] = is_array($options['tags'])
                ? implode(',', $options['tags'])
                : (string) $options['tags'];
        }

        $signature = $this->generateSignature($signedParams);

        $formFields = array_merge($signedParams, [
            'api_key'   => $this->apiKey,
            'signature' => $signature,
        ]);

        try {
            $request = Http::acceptJson()->timeout($this->timeout);

            if ($file instanceof UploadedFile) {
                $response = $request->attach(
                    'file',
                    file_get_contents($file->getRealPath()),
                    $file->getClientOriginalName()
                )->post($endpoint, $formFields);
            } elseif (is_string($file) && is_file($file)) {
                $response = $request->attach(
                    'file',
                    file_get_contents($file),
                    basename($file)
                )->post($endpoint, $formFields);
            } else {
                // Remote HTTPS URL or base64 data URI
                $response = $request->asForm()->post($endpoint, array_merge($formFields, [
                    'file' => $file,
                ]));
            }

            $body = $response->json() ?? [];

            if ($response->successful() && !empty($body['secure_url'])) {
                Log::info('[CloudinaryImageService] Image uploaded successfully.', [
                    'public_id'  => $body['public_id'] ?? null,
                    'secure_url' => $body['secure_url'],
                    'bytes'      => $body['bytes'] ?? null,
                ]);

                return [
                    'uploaded'      => true,
                    'provider'      => 'cloudinary',
                    'secure_url'    => $body['secure_url'],
                    'optimized_url' => $this->buildOptimizedUrl($body['public_id']),
                    'public_id'     => $body['public_id'] ?? null,
                    'asset_id'      => $body['asset_id'] ?? null,
                    'format'        => $body['format'] ?? null,
                    'width'         => $body['width'] ?? null,
                    'height'        => $body['height'] ?? null,
                    'bytes'         => $body['bytes'] ?? null,
                    'error'         => null,
                ];
            }

            $errorMsg = $body['error']['message'] ?? $response->body() ?: 'Cloudinary upload failed.';
            Log::error('[CloudinaryImageService] Upload API error.', [
                'status' => $response->status(),
                'error'  => $errorMsg,
            ]);

            return [
                'uploaded'   => false,
                'provider'   => 'cloudinary',
                'secure_url' => null,
                'public_id'  => null,
                'asset_id'   => null,
                'error'      => $errorMsg,
            ];
        } catch (\Throwable $e) {
            Log::error('[CloudinaryImageService] HTTP upload exception: ' . $e->getMessage());

            return [
                'uploaded'   => false,
                'provider'   => 'cloudinary',
                'secure_url' => null,
                'public_id'  => null,
                'asset_id'   => null,
                'error'      => $e->getMessage(),
            ];
        }
    }

    /**
     * Permanently delete a single image asset from Cloudinary by public_id.
     */
    public function destroy(string $publicId, bool $invalidate = true): array
    {
        if (!$this->isConfigured()) {
            return [
                'deleted'  => false,
                'provider' => 'cloudinary',
                'error'    => 'Cloudinary credentials are not configured in .env.',
            ];
        }

        $endpoint = $this->resolveEndpoint('destroy', 'image');
        $signedParams = [
            'public_id'  => $publicId,
            'timestamp'  => time(),
            'invalidate' => $invalidate ? 'true' : 'false',
        ];

        $formFields = array_merge($signedParams, [
            'api_key'   => $this->apiKey,
            'signature' => $this->generateSignature($signedParams),
        ]);

        try {
            $response = Http::acceptJson()
                ->asForm()
                ->timeout($this->timeout)
                ->post($endpoint, $formFields);

            $body = $response->json() ?? [];
            $result = $body['result'] ?? null;
            $ok = $response->successful() && in_array($result, ['ok', 'not found'], true);

            return [
                'deleted'  => $ok,
                'provider' => 'cloudinary',
                'result'   => $result,
                'error'    => $ok ? null : ($body['error']['message'] ?? 'Cloudinary destroy failed.'),
            ];
        } catch (\Throwable $e) {
            Log::error('[CloudinaryImageService] Destroy exception: ' . $e->getMessage());

            return [
                'deleted'  => false,
                'provider' => 'cloudinary',
                'error'    => $e->getMessage(),
            ];
        }
    }

    /**
     * Build an optimized Cloudinary HTTPS delivery URL applying f_auto,q_auto best practices.
     */
    public function buildOptimizedUrl(string $publicId, string $transformations = 'f_auto,q_auto'): string
    {
        $cleanId = ltrim($publicId, '/');
        return "https://res.cloudinary.com/{$this->cloudName}/image/upload/{$transformations}/{$cleanId}";
    }

    /**
     * Return provider configuration status summary for diagnostics.
     */
    public function providerStatus(): array
    {
        return [
            'provider'      => 'cloudinary',
            'configured'    => $this->isConfigured(),
            'cloud_name'    => $this->cloudName,
            'upload_folder' => $this->defaultFolder,
            'endpoint'      => $this->cloudName ? $this->resolveEndpoint('upload', 'image') : null,
        ];
    }
}
