<?php

return [

    'paths' => ['api/*'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'https://qa.agenda.marcorp.mx',
        'https://agenda.marcorp.mx',
        'https://qa.app.marcorp.mx',
        'https://qa.rombi.marcorp.mx',
        'https://rombi.marcorp.mx',
        'https://app.marcorp.mx',

    ],

    'allowed_origins_patterns' => [
        '/^http:\/\/localhost:\d+$/',
        '/^https:\/\/localhost:\d+$/',
        '/^http:\/\/192\.168\.\d+\.\d+:\d+$/', // Eliminar para TEST y PRODUCCIÓN
        '/^https:\/\/([a-z0-9-]+\.)?punto-de-calma\.com$/',
        '/^https:\/\/([a-z0-9-]+\.)?marcorp\.mx$/',
    ],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
