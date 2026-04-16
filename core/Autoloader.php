<?php
declare(strict_types=1);

namespace Core;

/**
 * SwiftCart PSR-4 Autoloader — replaces Composer's vendor/autoload.php
 *
 * HOW IT WORKS:
 * PHP calls our load() method automatically whenever it encounters
 * a class it hasn't loaded yet. We convert the class name into a
 * file path using the PSR-4 convention and require that file.
 *
 * CONVENTION (namespace → file path):
 *   Core\Router                  →  core/Router.php
 *   App\Controllers\HomeController →  app/Controllers/HomeController.php
 *   App\Models\Product           →  app/Models/Product.php
 *
 * Rule: backslash in namespace = directory separator on disk.
 * First namespace segment is lowercased to match our folder names.
 */
class Autoloader
{
    /**
     * Register this autoloader with PHP's SPL autoload stack.
     *
     * After this runs, PHP will automatically call self::load()
     * whenever it encounters an unknown class name — before
     * throwing a "Class not found" fatal error.
     *
     * [self::class, 'load'] is PHP's way of passing a method
     * as a callable. self::class = the string "Core\Autoloader".
     */
    public static function register(): void
    {
        spl_autoload_register([self::class, 'load']);
    }

    /**
     * Convert a fully-qualified class name into a file path and require it.
     *
     * PHP calls this automatically with the full class name.
     * Example input: "App\Controllers\HomeController"
     *
     * @param string $class  Fully-qualified class name e.g. "App\Controllers\HomeController"
     */
    private static function load(string $class): void
    {
        // Step 1: Split "App\Controllers\HomeController" into ["App","Controllers","HomeController"]
        $parts = explode('\\', $class);

        // Step 2: Lowercase the first segment so "App" → "app", "Core" → "core"
        // This matches our actual folder names on disk (Linux is case-sensitive)
        $parts[0] = strtolower($parts[0]);

        // Step 3: Rejoin with the OS directory separator and add .php
        // On Linux: app/Controllers/HomeController.php
        // On Windows: app\Controllers\HomeController.php
        $relative = implode(DIRECTORY_SEPARATOR, $parts) . '.php';

        // Step 4: Build the full absolute path using ROOT (defined in public/index.php)
        $file = ROOT . DIRECTORY_SEPARATOR . $relative;

        // Step 5: Only require if the file actually exists.
        // If it doesn't, we silently return and let PHP throw its own
        // "Class not found" error with a useful message.
        if (file_exists($file)) {
            require $file;
        }
    }
}
