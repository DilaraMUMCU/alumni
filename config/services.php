<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party & OutServices Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration credentials for external service providers (OutServices)
    | such as Mailtrap Email API (Sandbox & Production Sending).
    | Reference: https://docs.mailtrap.io/api-docs
    |
    */

    'mailtrap' => [
        'api_token'    => env('MAILTRAP_API_TOKEN'),
        'use_sandbox'  => filter_var(env('MAILTRAP_USE_SANDBOX', true), FILTER_VALIDATE_BOOLEAN),
        'inbox_id'     => env('MAILTRAP_INBOX_ID'),
        'sandbox_url'  => env('MAILTRAP_SANDBOX_URL', 'https://sandbox.api.mailtrap.io/api/send'),
        'send_url'     => env('MAILTRAP_SEND_URL', 'https://send.api.mailtrap.io/api/send'),
        'from_address' => env('MAIL_FROM_ADDRESS', 'noreply@istanbul.edu.tr'),
        'from_name'    => env('MAIL_FROM_NAME', 'Istanbul Universitesi Mezun Portali'),
        'timeout'      => (int) env('MAILTRAP_TIMEOUT', 15),
    ],

    /*
    |--------------------------------------------------------------------------
    | Cloudinary Image & Media Provider (OutServices)
    | Reference: https://cloudinary.com/documentation/image_upload_api_reference
    |--------------------------------------------------------------------------
    */
    'cloudinary' => [
        'url'           => env('CLOUDINARY_URL'),
        'cloud_name'    => env('CLOUDINARY_CLOUD_NAME'),
        'api_key'       => env('CLOUDINARY_API_KEY'),
        'api_secret'    => env('CLOUDINARY_API_SECRET'),
        'upload_folder' => env('CLOUDINARY_UPLOAD_FOLDER', 'alumni'),
        'api_base_url'  => env('CLOUDINARY_API_BASE_URL', 'https://api.cloudinary.com/v1_1'),
        'timeout'       => (int) env('CLOUDINARY_TIMEOUT', 30),
    ],

    /*
    |--------------------------------------------------------------------------
    | Abstract Email Reputation (Email Intelligence) API (OutServices)
    | Reference: https://docs.abstractapi.com/api/email-reputation
    |--------------------------------------------------------------------------
    */
    'abstract_email_reputation' => [
        'api_key'  => env('ABSTRACT_EMAIL_REPUTATION_API_KEY'),
        'endpoint' => env('ABSTRACT_EMAIL_REPUTATION_ENDPOINT', 'https://emailreputation.abstractapi.com/v1/'),
        'timeout'  => (int) env('ABSTRACT_EMAIL_REPUTATION_TIMEOUT', 10),
    ],

    /*
    |--------------------------------------------------------------------------
    | Geoapify Forward Geocoding & Map Tiles API (OutServices)
    |--------------------------------------------------------------------------
    */
    'geoapify' => [
        'api_key'          => env('GEOAPIFY_API_KEY'),
        'geocode_base_url' => env('GEOAPIFY_GEOCODE_BASE_URL', 'https://api.geoapify.com/v1'),
        'maps_base_url'    => env('GEOAPIFY_MAPS_BASE_URL', 'https://maps.geoapify.com/v1'),
        'default_style'    => env('GEOAPIFY_MAP_STYLE', 'osm-bright'),
        'timeout'          => (int) env('GEOAPIFY_TIMEOUT', 10),
    ],

];
