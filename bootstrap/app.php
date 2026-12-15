<?php

declare(strict_types=1);

use DI\Container;
use DI\ContainerBuilder;
use Dotenv\Dotenv;
use Slim\App;
use Slim\Factory\AppFactory;

$rootDir = dirname(__DIR__);

$dotenv = Dotenv::createImmutable($rootDir);
$dotenv->safeLoad();

$containerBuilder = new ContainerBuilder();
$containerBuilder->addDefinitions($rootDir . '/config/container.php');
$container = $containerBuilder->build();

$app = AppFactory::createFromContainer($container);

$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();

/** @var array{app: array{debug: bool}} $settings */
$settings = $container->get('settings');
$debug = $settings['app']['debug'];

$app->addErrorMiddleware($debug, $debug, $debug);

/** @var callable(App<Container>): void $registerRoutes */
$registerRoutes = require $rootDir . '/config/routes.php';
$registerRoutes($app);

return $app;
