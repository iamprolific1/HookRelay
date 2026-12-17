<?php
declare(strict_types=1);

use App\Core\Router;
use App\Controllers\IndexController;

return static function (
    Router $router,
    IndexController $indexController
) {
    $router->get('/', [$indexController, 'index']);
};