<?php

declare(strict_types=1);

use App\Database;

return [
    Database::class => function (): Database {
        return new Database(
            host: $_ENV['DB_HOST'],
            port: (int) ($_ENV['DB_PORT']),
            database: $_ENV['DB_DATABASE'],
            username: $_ENV['DB_USERNAME'],
            password: $_ENV['DB_PASSWORD']
        );
    }
];