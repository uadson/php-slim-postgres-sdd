<?php

declare(strict_types=1);

use DI\Container;
use Psr\Container\ContainerInterface;

return [
    'settings' => static function (): array {
        $env = static function (string $key, string $default = ''): string {
            $value = $_ENV[$key] ?? getenv($key);

            return is_string($value) && $value !== '' ? $value : $default;
        };

        return [
            'app' => [
                'name' => $env('APP_NAME', 'slim-sdd-app'),
                'env' => $env('APP_ENV', 'development'),
                'debug' => filter_var($env('APP_DEBUG', 'true'), FILTER_VALIDATE_BOOLEAN),
            ],
            'db' => [
                'host' => $env('DB_HOST', 'postgres'),
                'port' => (int) $env('DB_PORT', '5432'),
                'database' => $env('DB_DATABASE', 'slim_app'),
                'username' => $env('DB_USERNAME', 'slim_user'),
                'password' => $env('DB_PASSWORD', 'slim_secret'),
            ],
        ];
    },

    PDO::class => static function (ContainerInterface $container): PDO {
        /** @var array{db: array{host: string, port: int, database: string, username: string, password: string}} $settings */
        $settings = $container->get('settings');
        $db = $settings['db'];

        $dsn = sprintf(
            'pgsql:host=%s;port=%d;dbname=%s',
            $db['host'],
            $db['port'],
            $db['database']
        );

        return new PDO($dsn, $db['username'], $db['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    },
];
