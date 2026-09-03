<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Signature URL
    |--------------------------------------------------------------------------
    |
    | Where the attribution link points. Override per site via GRIFFE_URL
    | without publishing this file.
    |
    */

    'url' => env('GRIFFE_URL', 'https://blackpigcreatif.agency'),

    /*
    |--------------------------------------------------------------------------
    | Link Attributes
    |--------------------------------------------------------------------------
    |
    | The rel default is intentionally noopener only, not nofollow. These are
    | our own client sites, so the credit is a legitimate dofollow backlink.
    | Set 'nofollow noopener' for any client who would rather it did not pass
    | link equity.
    |
    */

    'target' => '_blank',

    'rel' => 'noopener',

    /*
    |--------------------------------------------------------------------------
    | Locale Fallback
    |--------------------------------------------------------------------------
    |
    | Locale used for the built-in presets when the application locale has no
    | Griffe translations.
    |
    */

    'locale_fallback' => 'fr',

];
