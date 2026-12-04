<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Travelinsa Contact Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi kontak resmi Travelinsa. Dapat disesuaikan melalui .env
    | apabila diperlukan tanpa mengubah kode aplikasi.
    |
    */

    'contact_email' => env('TRAVELINSA_CONTACT_EMAIL', 'travelinsa@gmail.com'),
    'contact_phone' => env('TRAVELINSA_CONTACT_PHONE', '08883114099'),
    'whatsapp'      => env('TRAVELINSA_WHATSAPP', '628883114099'),
    'office_address'=> env('TRAVELINSA_OFFICE_ADDRESS', null),
    'support_hours' => env('TRAVELINSA_SUPPORT_HOURS', '08.00–16.00 WIB'),

    'instagram'     => env('TRAVELINSA_INSTAGRAM', null),
    'youtube'       => env('TRAVELINSA_YOUTUBE', null),
    'facebook'      => env('TRAVELINSA_FACEBOOK', null),
];
