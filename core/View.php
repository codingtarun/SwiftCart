<?php
declare(strict_types=1);

namespace Core;

/**
 * View — resolves and renders PHP templates.
 *
 * TEMPLATE LOOKUP ORDER:
 *   1. themes/{active-theme}/{template}.php
 *   2. themes/default/{template}.php  (fallback)
 *
 * This means a custom theme only needs to override the files it changes.
 * Everything else falls back to the default theme automatically.
 *
 * RENDERING FLOW:
 *   1. Find the template file
 *   2. extract() the data array into variables
 *   3. ob_start() — capture output into a buffer
 *   4. require the template file (it echoes HTML with PHP variables)
 *   5. ob_get_clean() — grab the captured HTML
 *   6. Pass it to the layout as $content
 *   7. Render the layout (which echoes $content in the right place)
 *   8. Return the final complete HTML string
 */
class View
{
    // Active theme name — read from config('app.theme')
    private string $theme;

    public function __construct()
    {
        $this->theme = \Core\Config::get('app.theme', 'default');
    }

    /**
     * Render a template and return the full HTML string.
     *
     * @param string $template  Path relative to themes/  e.g. 'pages/home'
     * @param array  $data      Variables to extract into the template's scope
     * @param string $layout    Layout file to wrap the template in
     */
    public function render(string $template, array $data = [], string $layout = 'layouts/main'): string
    {
        // Step 1: Find the template file
        $templateFile = $this->resolve($template);

        // Step 2: Render the inner template (page content only)
        $content = $this->renderFile($templateFile, $data);

        // Step 3: Find and render the layout, passing $content into it
        // The layout is also a PHP file — it receives $content as a variable
        $layoutFile = $this->resolve($layout);

        // We merge $data with $content so the layout can access both
        // page-specific data (title, etc.) AND the rendered content
        return $this->renderFile($layoutFile, array_merge($data, ['content' => $content]));
    }

    /**
     * Render a template file in isolation and return its output.
     *
     * WHY a separate method?
     * Each file gets its own call so ob_start/ob_get_clean pairs are clean.
     * Nesting output buffers works but is hard to debug — keep them flat.
     *
     * @param string $__file  Absolute path to the PHP template file
     * @param array  $__data  Variables to make available inside the template
     */
    private function renderFile(string $__file, array $__data): string
    {
        // extract() creates variables from array keys in the current scope.
        // We use $__data (double underscore) to avoid clashing with a
        // template variable that might also be called $data.
        extract($__data, EXTR_SKIP);
        // EXTR_SKIP: if a variable already exists in scope, don't overwrite it.
        // Protects against a template accidentally shadowing $__file itself.

        ob_start();

        // require inside a method — the template runs in THIS scope,
        // so it has access to all the extract()'d variables above.
        require $__file;

        return ob_get_clean();
    }

    /**
     * Find a template file — active theme first, default theme as fallback.
     *
     * @param string $template  e.g. 'pages/home' or 'layouts/main'
     * @throws \RuntimeException if template not found in either theme
     */
    private function resolve(string $template): string
    {
        $filename = $template . '.php';

        // Try the active theme first
        $primary = THEMES . '/' . $this->theme . '/' . $filename;
        if (file_exists($primary)) {
            return $primary;
        }

        // Fall back to the default theme
        $fallback = THEMES . '/default/' . $filename;
        if (file_exists($fallback)) {
            return $fallback;
        }

        throw new \RuntimeException(
            "View [{$template}] not found in theme [{$this->theme}] or default theme."
        );
    }
}
