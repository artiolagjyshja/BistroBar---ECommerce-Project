<?php

return [

    'defaults' => [
        'guard' => 'klient',
        'passwords' => 'klientet',
    ],

    'guards' => [
        'klient' => [
            'driver' => 'session',
            'provider' => 'klientet',
        ],
    ],

    'providers' => [
        'klientet' => [
            'driver' => 'eloquent',
            'model' => App\Models\Klienti::class,
        ],
    ],

    'passwords' => [
        'klientet' => [
            'provider' => 'klientet',
            'table' => 'password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];