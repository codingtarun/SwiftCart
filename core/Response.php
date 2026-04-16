<?php
declare(strict_types=1);

namespace Core;

/**
 * Response — sends HTTP responses cleanly.
 *
 * Three types of responses in SwiftCart:
 *   1. HTML pages    — rendered by View, output via send()
 *   2. JSON          — API endpoints, consumed by JS fetch()
 *   3. Redirects     — send the browser to a different URL
 *
 * WHY centralise this?
 * Calling header(), http_response_code(), echo, json_encode()
 * scattered across controllers is messy and error-prone.
 * One method call here does it all correctly every time.
 */
class Response
{
    // ── HTML RESPONSE ─────────────────────────────────────────────────────────

    /**
     * Send an HTML string to the browser.
     *
     * @param string $html    The HTML to send
     * @param int    $status  HTTP status code (200, 404, 500 etc.)
     */
    public function send(string $html, int $status = 200): void
    {
        http_response_code($status);
        echo $html;
    }

    // ── JSON RESPONSE ─────────────────────────────────────────────────────────

    /**
     * Send a successful JSON response.
     *
     * Used by all API controllers — JS fetch() reads this.
     *
     * Format: { "success": true, "data": {...}, "message": "..." }
     */
    public function json(mixed $data = null, string $message = '', int $status = 200): void
    {
        $this->sendJson([
            'success' => true,
            'data' => $data,
            'message' => $message,
        ], $status);
    }

    /**
     * Send an error JSON response.
     *
     * Format: { "success": false, "data": null, "message": "Error text" }
     */
    public function error(string $message, int $status = 400): void
    {
        $this->sendJson([
            'success' => false,
            'data' => null,
            'message' => $message,
        ], $status);
    }

    /**
     * The actual JSON sender — sets the correct Content-Type header.
     *
     * WHY Content-Type: application/json?
     * Without it, the browser treats the response as HTML.
     * JS fetch() also reads this header to know how to parse the body.
     *
     * WHY must header() be called before any echo?
     * HTTP headers are sent before the body. Once you echo anything,
     * PHP flushes the headers automatically — you can't change them after.
     */
    private function sendJson(array $payload, int $status): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');

        // JSON_UNESCAPED_UNICODE: keeps ₹ as ₹, not \u20b9
        // JSON_UNESCAPED_SLASHES: keeps /path/to as /path/to, not \/path\/to
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    // ── REDIRECT ──────────────────────────────────────────────────────────────

    /**
     * Send the browser to a different URL.
     *
     * HTTP 302 = temporary redirect (default — browser doesn't cache it)
     * HTTP 301 = permanent redirect (browser caches it — use carefully)
     *
     * exit() after the header is CRITICAL.
     * Without it, PHP continues executing the rest of the controller
     * even though the browser is already navigating away.
     */
    public function redirect(string $url, int $status = 302): void
    {
        http_response_code($status);
        header('Location: ' . $url);
        exit();
    }

    /**
     * Shortcut — redirect to a SwiftCart route using url() helper.
     *
     * Usage: $response->redirectTo('cart')
     *        instead of: $response->redirect(url('cart'))
     */
    public function redirectTo(string $path, int $status = 302): void
    {
        $this->redirect(url($path), $status);
    }
}
