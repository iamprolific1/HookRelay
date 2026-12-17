<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function add(
        string $method,
        string $path,
        callable|array $handler,
        array $middleware = []
    ): void {
        $names = [];

        // Normalize the route path.
        $normalizedPath = $path === '/'
            ? '/'
            : '/' . trim($path, '/');

        // Escape special regex characters.
        $quoted = preg_quote($normalizedPath, '~');

        // Replace route parameters with regex capture groups.
        $regex = preg_replace_callback(
            '/\\\\\{([A-Za-z_][A-Za-z0-9_]*)\\\\\}/',
            static function (array $matches) use (&$names): string {
                $names[] = $matches[1];

                return '([^/]+)';
            },
            $quoted
        );

        $this->routes[] = [
            strtoupper($method),
            $normalizedPath,
            '~^' . $regex . '/?$~',
            $names,
            $handler,
            $middleware
        ];
    }

    public function get(
        string $path,
        callable|array $handler,
        array $middleware = []
    ): void {
        $this->add('GET', $path, $handler, $middleware);
    }

    public function post(
        string $path,
        callable|array $handler,
        array $middleware = []
    ): void {
        $this->add('POST', $path, $handler, $middleware);
    }

    public function dispatch(Request $request): Response
    {
        $pathMatches = [];

        foreach ($this->routes as [
            $method,
            $path,
            $regex,
            $names,
            $handler,
            $middleware
        ]) {
            $matches = [];

            // Check whether the requested URL matches this route.
            if (!preg_match($regex, $request->path(), $matches)) {
                continue;
            }

            // Track methods registered for this URL.
            $pathMatches[] = $method;

            // Check whether the HTTP method matches.
            if ($method !== $request->method()) {
                continue;
            }

            // Remove the full matched URL, leaving only parameters.
            array_shift($matches);

            // Map captured values to their parameter names.
            $params = array_combine(
                $names,
                array_map('rawurldecode', $matches)
            ) ?: [];

            // Create the route handler.
            $next = fn(Request $req): Response =>
                $this->invoke($handler, $req, $params);

            // Apply middleware in registration order.
            foreach (array_reverse($middleware) as $layer) {
                $downstream = $next;

                $next = fn(Request $req): Response =>
                    $layer($req, $downstream);
            }

            return $next($request);
        }

        // URL exists, but the HTTP method is not supported.
        if ($pathMatches) {
            return new Response(
                'Method Not Allowed',
                405,
                [
                    'Content-Type' => 'text/plain; charset=UTF-8',
                    'Allow' => implode(
                        ', ',
                        array_values(array_unique($pathMatches))
                    )
                ]
            );
        }

        // No registered route matches the requested URL.
        return Response::html('Not Found', 404);
    }

    public function invoke(
        callable|array $handler,
        Request $request,
        array $params
    ): Response {
        $result = is_array($handler)
            ? ($handler[0])->{$handler[1]}(
                $request,
                ...array_values($params)
            )
            : $handler(
                $request,
                ...array_values($params)
            );

        return $result instanceof Response
            ? $result
            : Response::html((string) $result);
    }
}
