<?php
declare(strict_types=1);

namespace Core;

/**
 * Config — dot-notation access to config files.
 *
 * Usage:
 *   Config::get('app.name')              → 'SwiftCart'
 *   Config::get('store.currency_symbol') → '₹'
 *   Config::get('app.missing', 'fallback') → 'fallback'
 *
 * How it works:
 *   'store.currency_symbol' splits into ['store', 'currency_symbol'].
 *   First segment = filename  → loads config/store.php
 *   Rest of segments = keys   → walks into the array
 */
class Config
{
    // Stores already-loaded config arrays so we don't read the file on every call.
    // Key = config file name (e.g. 'store'), value = the array from that file.
    private static array $cache = [];

    /**
     * Get a config value using dot notation.
     *
     * @param string $key      Dot-separated key e.g. 'store.currency_symbol'
     * @param mixed  $default  Returned if the key doesn't exist
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        // Step 1: Split 'store.currency_symbol' → ['store', 'currency_symbol']
        $parts = explode('.', $key);

        // Step 2: First segment is the config filename
        $file = array_shift($parts);   // removes and returns 'store', $parts is now ['currency_symbol']

        // Step 3: Load the config file if we haven't already
        if (!isset(self::$cache[$file])) {
            $path = CONFIG . '/' . $file . '.php';

            // If the config file doesn't exist, return the default immediately
            if (!file_exists($path)) {
                return $default;
            }

            // require returns the array from the config file — store it in cache
            self::$cache[$file] = require $path;
        }

        // Step 4: Walk into the array using remaining key segments
        // Start with the full config array for this file
        $value = self::$cache[$file];

        foreach ($parts as $segment) {
            // If the current level isn't an array or the key doesn't exist, return default
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }

            // Go one level deeper
            $value = $value[$segment];
        }

        return $value;
    }

    /**
     * Bust the cache for a specific file (or all files).
     * Call after writing a new value to a config file so the
     * next Config::get() re-reads from disk.
     */
    public static function reload(string $file = null): void
    {
        if ($file !== null) {
            unset(self::$cache[$file]);
        } else {
            self::$cache = [];
        }
    }
}
