<?php

declare(strict_types=1);

namespace Tests;

use DI\Container;
use PHPUnit\Framework\TestCase;
use Slim\App;
use Slim\Psr7\Factory\ServerRequestFactory;

final class HealthCheckTest extends TestCase
{
    /**
     * @return App<Container>
     */
    private function createApp(): App
    {
        /** @var App<Container> $app */
        $app = require dirname(__DIR__) . '/bootstrap/app.php';

        return $app;
    }

    public function testRootEndpointReturnsFrameworkMetadata(): void
    {
        $app = $this->createApp();
        $request = (new ServerRequestFactory())->createServerRequest('GET', '/');
        $response = $app->handle($request);

        self::assertSame(200, $response->getStatusCode());
        self::assertSame('application/json', $response->getHeaderLine('Content-Type'));

        $data = json_decode((string) $response->getBody(), true);
        self::assertIsArray($data);
        self::assertSame('ok', $data['status'] ?? null);
        self::assertSame('Slim 4', $data['framework'] ?? null);
        self::assertArrayHasKey('php', $data);
    }

    public function testHealthEndpointConfirmsDatabaseConnection(): void
    {
        $app = $this->createApp();
        $request = (new ServerRequestFactory())->createServerRequest('GET', '/health');
        $response = $app->handle($request);

        self::assertSame(200, $response->getStatusCode());
        self::assertSame('application/json', $response->getHeaderLine('Content-Type'));

        $data = json_decode((string) $response->getBody(), true);
        self::assertIsArray($data);
        self::assertSame('ok', $data['status'] ?? null);
        self::assertSame('connected', $data['database'] ?? null);
    }
}
