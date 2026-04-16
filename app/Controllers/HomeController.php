<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Request;
use Core\Response;

class HomeController extends BaseController
{
    public function index(Request $request, Response $response): void
    {
        $this->view('pages/home', [
            'title' => 'Welcome to SwiftCart',
        ]);
    }
}
