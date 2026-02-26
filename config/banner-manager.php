<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Banner Manager Table Prefix
    |--------------------------------------------------------------------------
    |
    | Prefix for banner manager tables. Set to null for no prefix.
    |
    */
    'table_prefix' => null,

    /*
    |--------------------------------------------------------------------------
    | Banner Manager Tables
    |--------------------------------------------------------------------------
    |
    | Database table names for banner manager.
    |
    */
    'tables' => [
        'banner_groups' => 'banner_groups',
        'banners' => 'banners',
        'banner_translations' => 'banner_translations',
    ],

    /*
    |--------------------------------------------------------------------------
    | Supported Locales
    |--------------------------------------------------------------------------
    |
    | List of supported locales for banner translations.
    |
    */
    'supported_locales' => ['it', 'en'],

    /*
    |--------------------------------------------------------------------------
    | Default Locale
    |--------------------------------------------------------------------------
    |
    | The default locale used for non-translatable banners and as fallback.
    |
    */
    'default_locale' => 'it',

    /*
    |--------------------------------------------------------------------------
    | Default Banner View
    |--------------------------------------------------------------------------
    |
    | The default view used to render banners.
    |
    */
    'default_view' => 'banner-manager::banner',

    /*
    |--------------------------------------------------------------------------
    | Admin Route Prefix
    |--------------------------------------------------------------------------
    |
    | The prefix for admin routes.
    |
    */
    'admin_route_prefix' => 'admin',

    /*
    |--------------------------------------------------------------------------
    | Admin Route Middleware
    |--------------------------------------------------------------------------
    |
    | Middleware applied to admin routes.
    |
    */
    'admin_middleware' => ['web', 'auth', \App\Http\Middleware\AdminMiddleware::class],
];
