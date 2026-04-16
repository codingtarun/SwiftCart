# SwiftCart Claude Code Commands

## How to use these
Type these in Claude Code chat to trigger specific workflows.

---

## /new-controller {Name}
Creates a new controller in `app/Controllers/`.

**What to generate:**
```php
<?php
declare(strict_types=1);
namespace App\Controllers;
use Core\Request;

class {Name}Controller extends BaseController
{
    public function index(Request $request): void
    {
        $this->view('pages/{name}', [
            'pageTitle' => '{Name}',
        ]);
    }
}
```
Also add route to `routes/web.php`.

---

## /new-model {Name}
Creates a new model in `app/Models/`.

**What to generate:**
```php
<?php
declare(strict_types=1);
namespace App\Models;

class {Name} extends BaseModel
{
    protected static string $table = '{names}';  // pluralised, snake_case
}
```

---

## /new-migration {description}
Creates a numbered migration in `database/migrations/`.

**Format:** `NNN_create_{table}_table.php`
**Must include:** `up` (CREATE TABLE) and `down` (DROP TABLE) keys.
**Always include:** `id`, `created_at`, `updated_at` columns.

---

## /new-middleware {Name}
Creates middleware in `app/Middleware/`.

**What to generate:**
```php
<?php
declare(strict_types=1);
namespace App\Middleware;
use Core\Request;
use Core\Response;

class {Name}Middleware
{
    public function handle(Request $request): void
    {
        // check something
        // if fails: Response::error('...', 403); or Response::redirect(url('...'));
    }
}
```

---

## /new-plugin {name}
Creates a plugin scaffold in `plugins/{name}/`.

**Files to create:**
- `plugin.json` — name, version, author, description, hooks
- `plugin.php` — add_action / add_filter calls
- `{ClassName}.php` — main plugin class

---

## /new-theme {name}
Creates a theme scaffold in `themes/{name}/`.

**Files to create:**
- `theme.json` with `"parent": "default"`
- Empty `assets/css/style.css`
- Empty `assets/js/theme.js`
- `pages/` folder (empty — overrides go here)

---

## /new-api-endpoint {route} {Controller@method}
Creates a JSON API controller method.

**Rules:**
- Controller goes in `app/Controllers/Api/`
- Always returns JSON via `$this->success()` or `$this->error()`
- Add to `routes/api.php`

---

## /explain {file}
Read and explain a SwiftCart file in the context of the overall architecture.
Show how it connects to other files.

---

## /security-check {file}
Review a file for SwiftCart security issues:
- Unescaped output (XSS)
- Raw SQL (injection)
- Missing CSRF
- Direct superglobal access
- Insecure file handling

---

## /add-hook {hook-name}
Add a `do_action()` or `apply_filter()` call at the right place in a template or controller.
Explain what plugins can do at this hook point.

---

## Workflow Reminders for Claude Code

When writing any PHP file:
1. Start with `declare(strict_types=1);`
2. Use the correct namespace
3. Escape ALL template output with `e()`
4. Use prepared statements in ALL queries
5. Extend the right base class (BaseController, BaseModel)

When writing any JS:
1. Use the module pattern with `init()`
2. Use event delegation on `document`
3. Include CSRF token in all POST fetch calls
4. Use `async/await` not `.then()`
5. Use `data-*` attributes as the PHP→JS bridge

When creating a new feature, always ask:
- Which controller handles the request?
- Which model fetches the data?
- Which template renders the output?
- Which route registers the URL?
- Which middleware protects it?
- Which hook points should be added for plugins?
