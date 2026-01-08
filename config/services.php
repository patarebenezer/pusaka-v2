<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'siskohat' => [
        'key' => env('SISKOHAT_KEY', 'pBgL$%12A'),
        'endpoint' => env('SISKOHAT_ENDPOINT', 'http://haji.kemenag.go.id/haji-pintar/api-siskohat/siskohat'),
    ],

    'simpu' => [
        'key' => env('SIMPU_KEY', 'RQ4!2@4VSr'),
        'endpoint' => env('SIMPU_ENDPOINT', 'https://simpu.kemenag.go.id/apps/api'),
    ],

    'quran_kemenag' => [
        'endpoint' => env('QURAN_ENDPOINT', 'https://quranapi.lpmqkemenag.id/api/v1'),
    ],

    'kua_api' => [
        'key' => env('KUA_API_KEY', '$fb919maseicsefl3d12e02bidcbb6260bbdd351'),
        'endpoint' => env('KUA_API_ENDPOINT', 'https://simbi.kemenag.dev/adminlayanan/Datapi/Kua/index'),
    ],

    'jadwalsholat_bylocation_api' => [
        'endpoint' => env('JADWAL_SHOLAT_ENDPOINT', 'https://jadwalsholat.idn.sch.id/'),
    ],

    'jadwalsholat_bimasislam_api' => [
        'endpoint' => env('JADWAL_SHOLAT_BIMASISLAM_ENDPOINT', 'https://bimasislam.kemenag.go.id/apiv1/')

    ],

    'halal_api' => [
        'endpoint' => env('HALAL_ENDPOINT', 'http://cloud.halal.go.id/api_halal/api/')

    ],

    'ustadzkita' => [
        'endpoint' => env('USTADZKITA_ENDPOINT', 'https://ustadzkita.kemenag.go.id/api/v1/'),
        'email' => env('USTADZKITA_EMAIL', 'antwa1988@gmail.com'),
        'password' => env('USTADZKITA_PASS', 'Reset123456'),
    ],

    'sso' => [
        'key' => env('SSO_APP_ID', '41364d229135f9c4240d70ccfff687ea'),
        'endpoint' => env('SSO_ENDPOINT', 'sso.kemenag.go.id/auth'),
        'sign' => env('SSO_SIGN_URL', 'https://sso.kemenag.go.id/auth'),
    ],

    'simpeg' => [
        'endpoint' => env('SIMPEG_ENDPOINT', 'https://api.kemenag.go.id/v1'),
        'email' => env('SIMPEG_EMAIL', 'anismanis@gmail.com'),
        'password' => env('SIMPEG_PASSWORD', '123456'),
        'endpoint_mobile' => env('SIMPEG_ABSENSI_ENDPOINT', 'https://absensi.kemenag.go.id/api/mobile'),
    ],

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
    'emis' => [
        'endpoint' => env('EMIS_ENDPOINT', 'https://emispendis.kemenag.go.id/pdpontrenv2/ws'),
    ],
    'sikap' => [
        'endpoint' => env('SIKAP_ENDPOINT', 'https://sikap.kemenag.go.id/api'),
    ],
    'simba' => [
        'endpoint' => env('PONTREN_BANTUAN_ENDPOINT', 'https://dev.impstudio.id/pontren_bantuan/api'),
    ],
    'halal_url_dev' => [
        'endpoint' => env('HALAL_API_DEV', 'https://dev-api.halal.go.id/v1/')
    ],
    'halal_url_dev_file' => [
        'endpoint' => env('HALAL_API_DEV_FILE', 'https://test.halal.go.id/')
    ],
    'halal_url_search' => [
        'endpoint' => env('HALAL_SEARCH_ENDPOINT', 'https://prod-api.halal.go.id/v1/'),
        'token' => env('HALAL_SEARCH_TOKEN', '.eyJzdWIiOiJhNGJjYzc5OS02YjM2LTQ1MWItYWE1ZC0yYWFiNmUzNGMzOGUiLCJyb2xlIjoic3VwZXJhcHAiLCJpYXQiOjE2NzI4MTQ1MzJ9.')
    ],

    'simkah' => [
        'endpoint' => env('SIMKAH_ENDPOINT', 'https://simkah4.kemenag.go.id'),
        'token' => env('SIMKAH_KEY', '9f4239d8948d3521e929f07f28717d6f')
    ],

    'haji_pintar_pusaka' => [
        'endpoint' => env('HAJI_PINTAR_PUSAKA_URL', 'https://haji.kemenag.go.id/haji-pintar/api-dev'),
        'key' => env('HAJI_PINTAR_PUSAKA_KEY', 'u8KGH!iK')
    ],

    'pintar' => [
        'endpoint' => env('PINTAR_ENDPOINT', 'https://be.lms-staging.madrasahkemenag.com/api/v1'),
        'username' => env('PINTAR_USERNAME', 'admin'),
        'password' => env('PINTAR_PASSWORD', 'Mzg4NzAwNjUtZWVjYy00ZWE0LWI3MzUtMzJjYTFjNGM0MzU2'),
    ],

    'kemenag' => [
        'news' => [
            'endpoint' => env('KEMENAG_NEWS_ENDPOINT', 'https://cms2023.kemenag.go.id/api'),
        ],
        'file_decree' => [
            'endpoint' => env('KEMENAG_FILE_DECREE_ENDPOINT', 'https://sso.kemenag.go.id/api'),
        ]
    ],

    'sso_kemenag' => [
        'client_id' => env('SSO_KEMENAG_ID', null),
        'client_secret' => env('SSO_KEMENAG_SECRET', null),
        'redirect' => env('SSO_KEMENAG_REDIRECT_URI', null),
        'uri' => env('SSO_KEMENAG_URI', null),
    ],

    'bantuan' => [
        'url' => env('URL_BANTUAN'),
        'nama_token' => env('NAMA_TOKEN_BANTUAN'),
        'token' => env('TOKEN_BANTUAN'),
        'key_encription' => env('KEY_ENCRIPTION_BANTUAN')
    ],

    'get_ip' => [
        'url' => env('URL_GET_IP', null),
    ],

    'pusaka_v3' => [
        'url' => env('URL_PUSAKA_V3', null),
    ]
];
