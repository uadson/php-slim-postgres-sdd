<?php

declare(strict_types=1);

use DI\ContainerBuilder;
use Dotenv\Dotenv;
use Slim\Factory\AppFactory;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use Slim\Handlers\Strategies\RequestResponseArgs;

define('APP_ROOT', dirname(__DIR__));

require APP_ROOT . '/vendor/autoload.php';

$dotenv = Dotenv::createImmutable(APP_ROOT);
$dotenv->safeload();

$builder = new ContainerBuilder;

$container = $builder->addDefinitions(APP_ROOT . '/config/definitions.php')
    ->build();

AppFactory::setContainer($container);

$app = AppFactory::create();

$collector = $app->getRouteCollector();
$collector->setDefaultInvocationStrategy(new RequestResponseArgs);

// List all products
$app->get('/api/v1/products', function (Request $request, Response $response){

    $repository = $this->get(\App\Repositories\ProductRepository::class);

    $data = $repository->getAll();

    $body = json_encode([
        'data' => $data,
        'message' => 'Products retrieved successfully',
    ]);

    $response->getBody()->write($body);
    
    return $response->withHeader('Content-Type', 'application/json');
});

// Get a single product by ID

/**
 * Standard route for getting a single product by ID is commented out. Uncomment and implement as needed.
 */
// $app->get('/api/v1/products/{id:[0-9]+}', function (Request $request, Response $response, array $args){
//     $id = $args['id'];
//     $response->getBody()->write($id);
//     return $response;
// });

$app->get('/api/v1/products/{id:[0-9]+}', function (Request $request, Response $response, string $id){
    $repository = $this->get(\App\Repositories\ProductRepository::class);

    $product = $repository->getById((int) $id);

    $body = json_encode([
        'data' => $product,
        'message' => $product ? 'Product retrieved successfully' : 'Product not found',
    ]);

    $response->getBody()->write($body);
    
    return $response->withHeader('Content-Type', 'application/json');
});

$app->run();