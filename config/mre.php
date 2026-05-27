<?php

return [

    'auth' => [
        'url' => env('MRE_AUTH_URL')
    ],

    'rrhh' => [
        'interop' => [
            'url' => env('MRE_RRHH_INTEROP_URL'),
            'app' => env('MRE_RRHH_INTEROP_APP'),
            'secret' => env('MRE_RRHH_INTEROP_API_KEY')
        ],

        'highest_authority' => [
            'app' => env('MRE_RRHH_HIGHEST_AUTHORITY_APP'),
            'secret' => env('MRE_RRHH_HIGHEST_AUTHORITY_API_KEY'),
        ],

        'person' => [
            'app' => env('MRE_RRHH_PERSON_APP'),
            'secret' => env('MRE_RRHH_PERSON_API_KEY'),
        ],

        'uni_org' => [
            'id' => [
                'dgcep' => env('MRE_RRHH_UNI_ORG_ID_DGCEP'),
                'ucp' => env('MRE_RRHH_UNI_ORG_ID_UCP'),
                'usi' => env('MRE_RRHH_UNI_ORG_ID_USI'),
                'ucs' => env('MRE_RRHH_UNI_ORG_ID_UCS'),
            ]
        ]
    ],

    'mail' => [
        'url' => env('MRE_MAIL_URL'),
        'app' => env('MRE_MAIL_APP'),
        'secret' => env('MRE_MAIL_API_KEY'),
        'address' => env('MRE_MAIL_FROM_ADDRESS'),
        'name' => env('MRE_MAIL_FROM_NAME'),
    ],

];
