<?php
declare(strict_types=1);

namespace Core;

class ErrorHandler
{
    public static function register(): void
    {
        error_reporting(E_ALL);
        ini_set('display_errors', '0');

        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
        register_shutdown_function([self::class, 'handleShutdown']);
    }

    public static function handleError(
        int $level,
        string $message,
        string $file = '',
        int $line = 0
    ): bool {
        if (!(error_reporting() & $level)) {
            return false;
        }

        throw new \ErrorException($message, 0, $level, $file, $line);
    }

    public static function handleException(\Throwable $e): void
    {
        self::render($e);
    }

    public static function handleShutdown(): void
    {
        $error = error_get_last();

        $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR];

        if ($error !== null && in_array($error['type'], $fatalTypes, strict: true)) {
            $e = new \ErrorException(
                $error['message'],
                0,
                $error['type'],
                $error['file'],
                $error['line']
            );
            self::render($e);
        }
    }

    private static function render(\Throwable $e): void
    {
        self::log($e);

        if (ob_get_level() > 0) {
            ob_end_clean();
        }

        http_response_code(500);

        $debug = \Core\Config::get('app.debug', false);

        if ($debug) {
            echo '<div style="font-family:monospace;background:#1e1e1e;color:#f8f8f2;padding:24px;margin:0;">';
            echo '<h2 style="color:#ff5555;margin-top:0;">⚠ ' . get_class($e) . '</h2>';
            echo '<p style="color:#f1fa8c;font-size:16px;">' . e($e->getMessage()) . '</p>';
            echo '<p style="color:#6272a4;">' . e($e->getFile()) . ' on line ' . $e->getLine() . '</p>';
            echo '<pre style="color:#f8f8f2;overflow:auto;border-top:1px solid #44475a;padding-top:16px;">';
            echo e($e->getTraceAsString());
            echo '</pre></div>';
        } else {
            echo '<!DOCTYPE html><html><head><title>Something went wrong</title></head><body>';
            echo '<h1>Something went wrong.</h1>';
            echo '<p>We\'ve been notified and are looking into it. Please try again shortly.</p>';
            echo '</body></html>';
        }

        exit(1);
    }

    private static function log(\Throwable $e): void
    {
        $logDir = STORAGE . '/logs';

        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, recursive: true);
        }

        $file = $logDir . '/' . date('Y-m-d') . '.log';
        $entry = sprintf(
            "[%s] %s: %s in %s on line %d\n",
            date('Y-m-d H:i:s'),
            get_class($e),
            $e->getMessage(),
            $e->getFile(),
            $e->getLine()
        );

        file_put_contents($file, $entry, FILE_APPEND | LOCK_EX);
    }
}
