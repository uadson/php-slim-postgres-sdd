<?php

declare(strict_types=1);

use DI\Container;
use Slim\App;

require dirname(__DIR__) . '/vendor/autoload.php';

/** @var App<Container> $app */
$app = require dirname(__DIR__) . '/bootstrap/app.php';
$app->run();
