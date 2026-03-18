<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SaaS Subscription Plans
    |--------------------------------------------------------------------------
    |
    | Define the available plans and their limits. The 'price_id' fields
    | should be replaced with your actual Stripe Price IDs.
    |
    */

    'plans' => [
        'starter' => [
            'name' => 'Starter',
            'price_monthly' => 29,
            'price_id_monthly' => env('STRIPE_STARTER_MONTHLY', 'price_starter_monthly'),
            'price_id_yearly'  => env('STRIPE_STARTER_YEARLY', 'price_starter_yearly'),
            'limits' => [
                'trucks' => 5,
                'drivers' => 10,
                'documents' => 50,
                'users' => 2,
            ],
            'features' => [
                'Compliance Calendar',
                'Document Management',
                'Email Alerts',
            ],
        ],

        'pro' => [
            'name' => 'Pro',
            'price_monthly' => 79,
            'price_id_monthly' => env('STRIPE_PRO_MONTHLY', 'price_pro_monthly'),
            'price_id_yearly'  => env('STRIPE_PRO_YEARLY', 'price_pro_yearly'),
            'limits' => [
                'trucks' => 25,
                'drivers' => 50,
                'documents' => 500,
                'users' => 10,
            ],
            'features' => [
                'Everything in Starter',
                'AI Document Processing',
                'SMS & WhatsApp Alerts',
                'Priority Support',
            ],
        ],

        'enterprise' => [
            'name' => 'Enterprise',
            'price_monthly' => 199,
            'price_id_monthly' => env('STRIPE_ENTERPRISE_MONTHLY', 'price_enterprise_monthly'),
            'price_id_yearly'  => env('STRIPE_ENTERPRISE_YEARLY', 'price_enterprise_yearly'),
            'limits' => [
                'trucks' => -1,   // unlimited
                'drivers' => -1,
                'documents' => -1,
                'users' => -1,
            ],
            'features' => [
                'Everything in Pro',
                'Unlimited Resources',
                'Custom Integrations',
                'Dedicated Account Manager',
                'SLA Guarantee',
            ],
        ],
    ],

];
