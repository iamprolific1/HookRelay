<?php
declare(strict_types=1);

namespace App\Core;

use Throwable;

final class Application
{
    public function __construct(
        private readonly AppConfig $appConfig,
        private readonly Router $router
    )
    {}

    public function handle(Request $request): Response
    {
        try {
            return $this->router->dispatch($request);
        } catch (Throwable $error) {
            if ($this->appConfig->get('app.debug')) return Response::html(
                '<h1>Application error</h1><pre>' . View::escape((string)$error) .'</pre>',
                500
            );
            return Response::html('Internal Server Error', 500);
        }
    }

}