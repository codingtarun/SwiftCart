<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Request;
use Core\Response;

class ProductController extends BaseController
{
    public function index(Request $request, Response $response): void
    {
        $this->view('pages/products', [
            'pageTitle' => 'All Products — SwiftCart',
            'metaDesc'  => 'Browse thousands of products at unbeatable prices.',
        ]);
    }

    public function show(Request $request, Response $response): void
    {
        $slug = $request->param('slug');

        $this->view('pages/product', [
            'slug'      => $slug,
            'pageTitle' => 'Product — SwiftCart',
        ]);
    }
}
