<?php
declare(strict_types=1);

namespace Core;

/**
 * Router — matches incoming URLs to controller methods.
 *
 * HOW IT WORKS:
 *   1. Routes are registered with get() or post()
 *   2. dispatch() compares the request path against each route pattern
 *   3. When a match is found, URL params are extracted and injected into Request
 *   4. The controller method is called with (Request, Response)
 *
 * ROUTE PATTERNS:
 *   /                           → exact match, homepage
 *   /product/{slug}             → {slug} matches any non-slash string
 *   /order/{id}/invoice         → {id} matches any non-slash string
 *
 * MIDDLEWARE:
 *   Routes can have middleware: ['AuthMiddleware', 'CsrfMiddleware']
 *   Each middleware runs before the controller and can abort the request.
 */
class Router
{
    // Registered routes — each entry is [pattern, handler, middleware]
    private array $routes = [];

    // ── ROUTE REGISTRATION ───────────────────────────────────────────────────

    /**
     * Register a GET route.
     *
     * @param string $pattern     URL pattern e.g. '/product/{slug}'
     * @param string $handler     'ControllerClass@method'
     * @param array  $middleware  Middleware class names to run first
     */
    public function get(string $pattern, string $handler, array $middleware = []): void
    {
        $this->add('GET', $pattern, $handler, $middleware);
    }

    /**
     * Register a POST route.
     */
    public function post(string $pattern, string $handler, array $middleware = []): void
    {
        $this->add('POST', $pattern, $handler, $middleware);
    }

    private function add(string $method, string $pattern, string $handler, array $middleware): void
    {
        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    // ── DISPATCH ─────────────────────────────────────────────────────────────

    /**
     * Match the request to a route and call the controller.
     *
     * Called once per request from App::run().
     */
    public function dispatch(Request $request, Response $response): void
    {
        $method = $request->method();
        $path = $request->path();

        foreach ($this->routes as $route) {

            // Step 1: HTTP method must match
            if ($route['method'] !== $method) {
                continue;
            }

            // Step 2: Convert pattern to regex and try to match the path
            $params = $this->match($route['pattern'], $path);

            if ($params === null) {
                continue;        // no match — try next route
            }

            // Step 3: Inject extracted URL params into the Request
            // Controller reads them via $request->param('slug')
            $request->setParams($params);

            // Step 4: Run middleware — each one can abort before controller runs
            foreach ($route['middleware'] as $middlewareClass) {
                $this->runMiddleware($middlewareClass, $request, $response);
            }

            // Step 5: Call the controller method
            $this->callHandler($route['handler'], $request, $response);

            return;   // route matched and handled — stop looking
        }

        // No route matched — 404
        $this->notFound($response);
    }

    // ── PATTERN MATCHING ─────────────────────────────────────────────────────

    /**
     * Convert a route pattern to a regex and match against the path.
     *
     * Returns an array of captured params on match, null on no match.
     *
     * Example:
     *   pattern: '/product/{slug}'
     *   path:    '/product/blue-shoes'
     *   returns: ['slug' => 'blue-shoes']
     */
    private function match(string $pattern, string $path): ?array
    {
        // Convert '{slug}' → '(?P<slug>[^/]+)'
        // preg_replace replaces every {word} with a named capture group
        $regex = preg_replace(
            '#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#',
            '(?P<$1>[^/]+)',
            $pattern
        );

        // Wrap in delimiters, anchor to start and end, case-insensitive
        // ^ = must start here,  $ = must end here — prevents partial matches
        $regex = '#^' . $regex . '$#i';

        if (!preg_match($regex, $path, $matches)) {
            return null;   // no match
        }

        // preg_match fills $matches with both numeric and named keys.
        // We only want the named ones — filter out numeric keys.
        $params = array_filter(
            $matches,
            fn($key) => !is_int($key),
            ARRAY_FILTER_USE_KEY
        );

        return $params;
    }

    // ── HANDLER DISPATCH ─────────────────────────────────────────────────────

    /**
     * Resolve 'HomeController@index' → instantiate + call the method.
     *
     * Controllers live in App\Controllers\
     * Handler string format: 'ClassName@methodName'
     */
    private function callHandler(string $handler, Request $request, Response $response): void
    {
        // Split 'HomeController@index' into ['HomeController', 'index']
        [$class, $method] = explode('@', $handler);

        $fqcn = 'App\\Controllers\\' . $class;

        if (!class_exists($fqcn)) {
            throw new \RuntimeException("Controller [{$fqcn}] not found.");
        }

        $controller = new $fqcn();

        if (!method_exists($controller, $method)) {
            throw new \RuntimeException("Method [{$method}] not found on [{$fqcn}].");
        }

        $controller->$method($request, $response);
    }

    /**
     * Resolve and run a middleware class.
     * Middleware receives Request, Response, and a $next callable.
     * If middleware calls $next(), the request continues.
     * If it doesn't, the request is aborted (redirect, error etc.)
     */
    private function runMiddleware(string $class, Request $request, Response $response): void
    {
        $fqcn = 'App\\Middleware\\' . $class;

        if (!class_exists($fqcn)) {
            throw new \RuntimeException("Middleware [{$fqcn}] not found.");
        }

        (new $fqcn())->handle($request, $response);
    }

    // ── 404 ───────────────────────────────────────────────────────────────────

    private function notFound(Response $response): void
    {
        $html = (new View())->render('pages/404', [
            'pageTitle' => 'Page Not Found — SwiftCart',
        ]);
        $response->send($html, 404);
    }
}
