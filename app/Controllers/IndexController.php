<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;

final class IndexController
{
    public function __construct(
        private readonly View $view
    ) {}

    public function index(Request $request): Response {
        return Response::html($this->view->render('index', ['title' => 'HookRelay', 'message' => 'A wehbook endpoint management platform']));
    }
}