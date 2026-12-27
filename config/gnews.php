<?php
return [
    'version' => '2.0.9',

    /*
    |--------------------------------------------------------------------------
    | Default country filter
    |--------------------------------------------------------------------------
    |
    | Comma separated ISO 3166-1 alpha-2 codes. They are not sent to GNews,
    | which takes only one: stories are filtered after they arrive, by the
    | country GNews gives for the source, and a story without one is kept.
    | Empty keeps every country.
    |
    */

    'default_country' => env('GNEWS_DEFAULT_COUNTRY', 'us,gb,ca,au'),

];
