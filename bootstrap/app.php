<?php
declare(strict_types=1);

use App\Core\Env;
use App\Core\AppConfig;
use App\Core\Application;
use App\Core\Router;
use App\Core\View;
use App\Controllers\IndexController;

require dirname(__DIR__) . '/vendor/autoload.php';
Env::load(dirname(__DIR__) . '/.env');
$values = [
    'app' => require dirname(__DIR__) . '/config/app.php',
    'database' => require dirname(__DIR__) . '/config/database.php'
];

$config = new AppConfig($values);
$router = new Router();
$view = new View(dirname(__DIR__) . '/app/Views');
$application = new Application($config, $router);

(require dirname(__DIR__) . '/routes/web.php')(
    $router,
    new IndexController($view),
);

return $application;