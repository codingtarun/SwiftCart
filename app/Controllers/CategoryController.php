<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Request;
use Core\Response;

class CategoryController extends BaseController
{
    public function index(Request $request, Response $response): void
    {
        $this->view('pages/categories', [
            'pageTitle' => 'Shop by Category — SwiftCart',
        ]);
    }

    public function show(Request $request, Response $response): void
    {
        $slug = $request->param('slug');

        $this->view('pages/category', [
            'slug'      => $slug,
            'pageTitle' => ucwords(str_replace('-', ' ', $slug)) . ' — SwiftCart',
        ]);
    }
}
