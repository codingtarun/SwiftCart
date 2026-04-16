<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\View;
use Core\Request;
use Core\Response;

/**
 * BaseController — parent class for all controllers.
 *
 * Provides shortcut methods so controllers don't need to
 * manually call View, Response etc. every time.
 *
 * Usage in a controller:
 *   $this->view('pages/product', ['product' => $product]);
 *   $this->redirect(url('cart'));
 *   $this->json(['count' => 3]);
 *   $this->error('Not found', 404);
 */
class BaseController
{
    protected Request $request;
    protected Response $response;

    public function __construct()
    {
        $this->response = new Response();
    }

    /**
     * Render a view template and send it as an HTML response.
     *
     * @param string $template  e.g. 'pages/home', 'pages/product'
     * @param array  $data      Variables passed into the template
     * @param int    $status    HTTP status code (default 200)
     */
    protected function view(string $template, array $data = [], int $status = 200): void
    {
        $html = (new View())->render($template, $data);
        $this->response->send($html, $status);
    }

    /**
     * Redirect to a URL.
     */
    protected function redirect(string $url): void
    {
        $this->response->redirect($url);
    }

    /**
     * Send a success JSON response (for API controllers).
     */
    protected function success(mixed $data = null, string $message = ''): void
    {
        $this->response->json($data, $message);
    }

    /**
     * Send an error JSON response (for API controllers).
     */
    protected function error(string $message, int $status = 400): void
    {
        $this->response->error($message, $status);
    }
}
