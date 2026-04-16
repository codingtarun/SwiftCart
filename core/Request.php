<?php
declare(strict_types=1);

namespace Core;

/**
 * Request — wraps the incoming HTTP request.
 *
 * Provides safe, typed access to URL params, form data,
 * query strings, JSON body, and server information.
 *
 * NEVER access $_GET, $_POST, $_SERVER directly outside this class.
 */
class Request
{
    // The HTTP method: GET, POST, PUT, DELETE, PATCH
    private string $method;

    // The URL path: /product/blue-shoes
    private string $path;

    // Query string params: /search?q=shoes → ['q' => 'shoes']
    private array $query;

    // POST form data
    private array $post;

    // URL params extracted by the router e.g. ['slug' => 'blue-shoes']
    private array $params = [];

    public function __construct()
    {
        // strtoupper ensures we always compare 'GET' not 'get'
        $this->method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        // parse_url extracts just the path from the full URI
        // /product/blue-shoes?ref=homepage  →  /product/blue-shoes
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $this->path = parse_url($uri, PHP_URL_PATH) ?? '/';

        $this->query = $_GET;
        $this->post = $_POST;
    }

    // ── HTTP METHOD ──────────────────────────────────────────────────────────

    public function method(): string
    {
        return $this->method;
    }

    public function isGet(): bool
    {
        return $this->method === 'GET';
    }

    public function isPost(): bool
    {
        return $this->method === 'POST';
    }

    // ── URL PATH ─────────────────────────────────────────────────────────────

    public function path(): string
    {
        return $this->path;
    }

    // ── INPUT — reads from POST (forms) ──────────────────────────────────────
    //
    // $default is returned when the key doesn't exist.
    // This prevents the "Undefined index" notices from raw $_POST access.

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->post[$key] ?? $default;
    }

    // ── QUERY — reads from GET (?key=value) ──────────────────────────────────

    public function query(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    // ── ALL — returns all POST data (for logging, debugging) ─────────────────

    public function all(): array
    {
        return $this->post;
    }

    // ── JSON BODY — for API requests that send application/json ──────────────
    //
    // JS fetch() sends data as JSON in the request body, not as form fields.
    // php://input is a stream that reads the raw request body.

    public function json(): array
    {
        $raw = file_get_contents('php://input');

        if (empty($raw)) {
            return [];
        }

        $data = json_decode($raw, associative: true);

        // json_decode returns null on invalid JSON — return empty array instead
        return is_array($data) ? $data : [];
    }

    // ── ROUTE PARAMS — set by the Router after matching ──────────────────────
    //
    // When the router matches /product/{slug} against /product/blue-shoes,
    // it calls setParams(['slug' => 'blue-shoes']) so controllers can read it.

    public function setParams(array $params): void
    {
        $this->params = $params;
    }

    public function param(string $key, mixed $default = null): mixed
    {
        return $this->params[$key] ?? $default;
    }

    // ── SERVER HELPERS ────────────────────────────────────────────────────────

    public function ip(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    public function isAjax(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
    }

    public function bearerToken(): ?string
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

        if (str_starts_with($header, 'Bearer ')) {
            return substr($header, 7);
        }

        return null;
    }
}
