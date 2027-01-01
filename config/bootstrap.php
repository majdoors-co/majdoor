<?php
/**
 * Loads `config/env.php` if present, otherwise falls back to `config/env.example.php`.
 */

declare(strict_types=1);

static $config = null;

if ($config === null) {
    $envFile = __DIR__ . '/env.php';
    if (file_exists($envFile)) {
        $config = require $envFile;
    } else {
        $config = require __DIR__ . '/env.example.php';
    }
}

return $config;
