<?php
/**
 * One School Gateway — Single Source of Truth config
 * Change anything here and it updates everywhere in the project.
 */

declare(strict_types=1);

return [
    // ==================== APP ====================
    'app' => [
        'name'        => 'One School Gateway',
        'short_name'  => 'OSG',
        'version'     => '1.0.0-MVP',
        'base_url'    => 'http://localhost:8080/',
        'timezone'    => 'Asia/Dhaka',
        'locale'      => 'en', // en | bn
        'debug'       => true,
    ],

    // ==================== DATABASE ====================
    'db' => [
        'host'     => 'db',
        'port'     => 3306,
        'name'     => 'osg_saas',
        'user'     => 'root',
        'pass'     => 'root',
        'charset'  => 'utf8mb4',
    ],

    // ==================== AUTH / ROLES ====================
    'auth' => [
        'roles'        => ['System Admin', 'School Admin', 'Staff', 'Student', 'Parent'],
        'default_role' => 'Student',
        'login_route'  => '/users/login',
        'logout_route' => '/users/logout',
    ],

    // ==================== PAYMENT (Bangladeshi gateways only) ====================
    'payment' => [
        'default_gateway' => 'sslcommerz',
        'currencies'      => ['BDT'],
        'gateways' => [
            'sslcommerz' => [
                'enabled'    => true,
                'store_id'   => '',
                'store_pass' => '',
                'sandbox'    => true,
                'callback_url' => '{base_url}payments/callback/sslcommerz',
                'success_url'  => '{base_url}payments/success',
                'fail_url'     => '{base_url}payments/fail',
                'cancel_url'   => '{base_url}payments/cancel',
            ],
            'bkash' => [
                'enabled'   => false, // Phase 2+
                'app_key'   => '',
                'app_secret'=> '',
            ],
            'nagad' => [
                'enabled'   => false, // Phase 2+
                'app_key'   => '',
                'app_secret'=> '',
            ],
        ],
    ],

    // ==================== PATHS ====================
    'paths' => [
        'root'    => dirname(__DIR__),
        'public'  => dirname(__DIR__) . '/public',
        'core'    => dirname(__DIR__) . '/core',
        'modules' => dirname(__DIR__) . '/modules',
        'uploads' => dirname(__DIR__) . '/uploads',
        'views'   => dirname(__DIR__) . '/modules',
    ],
];