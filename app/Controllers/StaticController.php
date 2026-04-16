<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Request;
use Core\Response;

class StaticController extends BaseController
{
    public function about(Request $request, Response $response): void
    {
        $this->view('pages/about', ['pageTitle' => 'About Us — SwiftCart']);
    }

    public function contact(Request $request, Response $response): void
    {
        $this->view('pages/contact', ['pageTitle' => 'Contact Us — SwiftCart']);
    }

    public function handleContact(Request $request, Response $response): void
    {
        // Session 9 — send email here
        $this->redirect(url('contact') . '?sent=1');
    }

    public function faq(Request $request, Response $response): void
    {
        $this->view('pages/faq', ['pageTitle' => 'FAQ — SwiftCart']);
    }

    public function shipping(Request $request, Response $response): void
    {
        $this->view('pages/shipping', ['pageTitle' => 'Shipping Info — SwiftCart']);
    }

    public function returns(Request $request, Response $response): void
    {
        $this->view('pages/returns-policy', ['pageTitle' => 'Returns Policy — SwiftCart']);
    }

    public function track(Request $request, Response $response): void
    {
        $this->view('pages/track', ['pageTitle' => 'Track Your Order — SwiftCart']);
    }

    public function privacy(Request $request, Response $response): void
    {
        $this->view('pages/privacy', ['pageTitle' => 'Privacy Policy — SwiftCart']);
    }

    public function terms(Request $request, Response $response): void
    {
        $this->view('pages/terms', ['pageTitle' => 'Terms of Use — SwiftCart']);
    }

    public function sitemap(Request $request, Response $response): void
    {
        $this->view('pages/sitemap', ['pageTitle' => 'Sitemap — SwiftCart']);
    }

    public function newsletter(Request $request, Response $response): void
    {
        // Session 9 — add to mailing list
        $this->redirect(url('') . '?subscribed=1');
    }
}
