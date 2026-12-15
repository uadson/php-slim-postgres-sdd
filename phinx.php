<?php

declare(strict_types=1);

use Dotenv\Dotenv;

require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

$env = static function (string $key, string $default = ''): string {
    $value = $_ENV[$key] ?? getenv($key);

    return is_string($value) && $value !== '' ? $value : $default;
};

return [
    'paths' => [
        'migrations' => '%%PHINX_CONFIG_DIR%%/database/migrations',
        'seeds' => '%%PHINX_CONFIG_DIR%%/database/seeds',
    ],
    'environments' => [
        'default_migration_table' => 'phinxlog',
        'default_environment' => 'development',
        'development' => [
            'adapter' => 'pgsql',
            'host' => $env('DB_HOST', 'postgres'),
            'name' => $env('DB_DATABASE', 'slim_app'),
            'user' => $env('DB_USERNAME', 'slim_user'),
            'pass' => $env('DB_PASSWORD', 'slim_secret'),
            'port' => (int) $env('DB_PORT', '5432'),
            'charset' => 'utf8',
        ],
    ],
    'version_order' => 'creation',
];
