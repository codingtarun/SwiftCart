<?php
declare(strict_types=1);

namespace Core;

/**
 * App — the engine start button.
 *
 * Creates the Request and Response objects, loads the routes,
 * and tells the Router to dispatch. One run() call per request.
 *
 * FLOW:
 *   public/index.php
 *     → bootstrap.php        (constants, autoloader, helpers, error handler)
 *     → App::run()           (request, response, routes, dispatch)
 *       → Router::dispatch() (match URL, run middleware, call controller)
 *         → Controller@method(Request, Response)
 */
class App
{
    private Router $router;
    private Request $request;
    private Response $response;

    public function __construct()
    {
        $this->router = new Router();
        $this->request = new Request();
        $this->response = new Response();
    }

    /**
     * Boot the application for this request.
     *
     * Loads route definitions then dispatches the request.
     * This is the only public method — one entry point, one job.
     */
    public function run(): void
    {
        // Load route definitions — these files call $router->get() / ->post()
        // We pass $router into the file's scope using require's return trick
        $router = $this->router;

        require ROOT . '/routes/web.php';
        require ROOT . '/routes/api.php';

        // Hand off to the router — it finds the right controller and calls it
        $this->router->dispatch($this->request, $this->response);
    }
}
