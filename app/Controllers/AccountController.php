<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Request;
use Core\Response;

class AccountController extends BaseController
{
    public function index(Request $request, Response $response): void
    {
        $this->view('pages/account/dashboard', [
            'pageTitle' => 'My Account — SwiftCart',
        ]);
    }

    public function orders(Request $request, Response $response): void
    {
        $this->view('pages/account/orders', [
            'pageTitle' => 'My Orders — SwiftCart',
        ]);
    }

    public function wishlist(Request $request, Response $response): void
    {
        $this->view('pages/account/wishlist', [
            'pageTitle' => 'My Wishlist — SwiftCart',
        ]);
    }

    public function addresses(Request $request, Response $response): void
    {
        $this->view('pages/account/addresses', [
            'pageTitle' => 'My Addresses — SwiftCart',
        ]);
    }

    public function returns(Request $request, Response $response): void
    {
        $this->view('pages/account/returns', [
            'pageTitle' => 'My Returns — SwiftCart',
        ]);
    }
}
