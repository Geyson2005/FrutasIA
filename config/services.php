<?php

// Agregar esta entrada al array return de tu config/services.php existente:
// (no reemplaces el archivo completo, solo agrega la clave 'ia')

return [

    /*
    |--------------------------------------------------------------------------
    | Servicios de terceros (mantén los que ya tengas)
    |--------------------------------------------------------------------------
    */

    'mailgun' => [
        'domain'   => env('MAILGUN_DOMAIN'),
        'secret'   => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme'   => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Microservicio de IA — FrutasIA Python/FastAPI
    |--------------------------------------------------------------------------
    | URL configurable desde .env con la clave PYTHON_AI_URL.
    | Valor por defecto: http://localhost:8001
    */
    'ia' => [
        'url' => env('PYTHON_AI_URL', 'http://localhost:8001'),
    ],

];
