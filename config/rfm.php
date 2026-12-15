<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| RFM platform defaults
|--------------------------------------------------------------------------
| Bootstrap values only. Farm-level values (timezone, currency, locale) live on
| the farm record; platform catalogs (languages, currencies) move to the
| database in Phase 1 and are managed from the /admin panel.
*/

return [

    'version' => '0.2.0',

    /*
     * Product branding shown on public/auth screens.
     * Asset paths are relative to /public and can be replaced without code changes.
     */
    'brand' => [
        'code' => 'RFM',
        'name_en' => 'REYADA FARM ERP',
        'logo' => 'images/brand/logo.webp',
        'logo_small' => 'images/brand/logo-192.webp',
        'login_hero' => 'images/brand/login-hero.webp',
        'favicon' => 'images/brand/favicon-64.png',
        'apple_touch_icon' => 'images/brand/apple-touch-icon.png',
        'support_url' => env('RFM_SUPPORT_URL'),
        'terms_url' => env('RFM_TERMS_URL'),
    ],

    'locales' => [
        'ar' => ['native' => 'العربية', 'dir' => 'rtl'],
        'en' => ['native' => 'English', 'dir' => 'ltr'],
    ],

    'default_locale' => 'ar',

    'currencies' => ['EGP', 'SAR', 'AED', 'KWD', 'QAR', 'OMR', 'BHD', 'JOD', 'USD', 'EUR'],

    'default_timezone' => 'Africa/Cairo',

    'default_country' => 'EG',

    /*
     * Global role templates (spatie teams: farm_id = null → available in every farm).
     * Permissions are attached in Phase 1 (Filament Shield).
     */
    'roles' => ['owner', 'manager', 'partner', 'supervisor', 'veterinarian', 'agronomist', 'accountant', 'worker'],

];
