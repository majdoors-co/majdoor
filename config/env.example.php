<?php
/**
 * Majdoors.com Environment Configuration Template
 * Copy this file to `config/env.php` on your Hostinger server and fill in your credentials.
 * NEVER commit `config/env.php` to GitHub.
 */

return [
    'app' => [
        'name' => 'Majdoors',
        'url' => 'https://majdoors.com',
        'env' => 'production', // 'local' or 'production'
        'debug' => false,
        'timezone' => 'Asia/Kolkata',
    ],
    'db' => [
        'host' => 'localhost',
        'port' => '3306',
        'name' => 'u123456789_majdoors',
        'user' => 'u123456789_admin',
        'pass' => 'CHANGE_ME_STRONG_PASSWORD',
        'charset' => 'utf8mb4',
    ],
    'session' => [
        'name' => 'MAJDOORS_SESSID',
        'lifetime' => 60 * 60 * 24 * 7, // 7 days
        'secure' => true, // Set false for local http://localhost testing
    ],
    'delivery' => [
        'default_fee' => 49,
        'free_threshold' => 999,
        'default_eta' => 'Delivery in 2 hours',
    ],
];
