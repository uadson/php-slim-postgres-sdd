<?php

declare(strict_types=1);

namespace App\Action;

use PDO;
use PDOException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class HealthCheckAction
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function __invoke(Request $request, Response $response): Response
    {
        try {
            $statement = $this->pdo->query('SELECT 1');
            if ($statement !== false) {
                $statement->fetchColumn();
            }

            $payload = json_encode([
                'status' => 'ok',
                'database' => 'connected',
            ], JSON_UNESCAPED_SLASHES) ?: '{}';

            $response->getBody()->write($payload);

            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(200);
        } catch (PDOException) {
            $payload = json_encode([
                'status' => 'error',
                'database' => 'disconnected',
            ], JSON_UNESCAPED_SLASHES) ?: '{}';

            $response->getBody()->write($payload);

            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(503);
        }
    }
}
