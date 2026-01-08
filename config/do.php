<?php

use Aws\Laravel\AwsServiceProvider;

return [

    /*
    |--------------------------------------------------------------------------
    | AWS SDK Configuration
    |--------------------------------------------------------------------------
    |
    | The configuration options set in this file will be passed directly to the
    | `Aws\Sdk` object, from which all client objects are created. This file
    | is published to the application config directory for modification by the
    | user. The full set of possible options are documented at:
    | http://docs.aws.amazon.com/aws-sdk-php/v3/guide/guide/configuration.html
    |
    */
    'credentials' => [
        'key'    => env('DO_SPACES_KEY', 'AKIATRIAWIFG7JFVQUOG'),
        'secret' => env('DO_SPACES_SECRET', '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'),
    ],
    'region' => env('DO_SPACES_REGION', 'ap-southeast-3'),
    'endpoint' => env('DO_SPACES_ENDPOINT','https://s3.ap-southeast-3.amazonaws.com/'),
    'url' => env('DO_SPACES_URL','https://pusaka.s3.ap-southeast-3.amazonaws.com/public'),
    'version' => 'latest',
    'ua_append' => [
        'L5MOD/' . AwsServiceProvider::VERSION,
    ],

    'bucket' => env('DO_SPACES_BUCKET','pusaka'),
];

?>