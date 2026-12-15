<?php

declare(strict_types=1);

use App\Action\HealthCheckAction;
use DI\Container;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\App;

/**
 * @param App<Container> $app
 */
return static function (App $app): void {
    $app->get('/', function (Request $request, Response $response): Response {
        $payload = json_encode([
            'status' => 'ok',
            'framework' => 'Slim 4',
            'php' => PHP_VERSION,
        ], JSON_UNESCAPED_SLASHES) ?: '{}';

        $response->getBody()->write($payload);

        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus(200);
    });

    $app->get('/health', HealthCheckAction::class);
};
