<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Request;
use Core\Response;

class CheckoutController extends BaseController
{
    public function index(Request $request, Response $response): void
    {
        $this->view('pages/checkout', [
            'pageTitle' => 'Checkout — SwiftCart',
        ]);
    }

    public function confirmation(Request $request, Response $response): void
    {
        $this->view('pages/order-confirmation', [
            'pageTitle' => 'Order Confirmed — SwiftCart',
        ]);
    }
}
