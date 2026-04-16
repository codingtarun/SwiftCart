<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Request;
use Core\Response;

class AuthController extends BaseController
{
    public function login(Request $request, Response $response): void
    {
        $this->view('pages/login', [
            'pageTitle' => 'Sign In — SwiftCart',
        ]);
    }

    public function register(Request $request, Response $response): void
    {
        $this->view('pages/register', [
            'pageTitle' => 'Create Account — SwiftCart',
        ]);
    }

    public function forgotPassword(Request $request, Response $response): void
    {
        $this->view('pages/forgot-password', [
            'pageTitle' => 'Reset Password — SwiftCart',
        ]);
    }

    public function handleLogin(Request $request, Response $response): void
    {
        // Session 7 — auth logic here
        $this->redirect(url('account'));
    }

    public function handleRegister(Request $request, Response $response): void
    {
        // Session 7 — registration logic here
        $this->redirect(url('account'));
    }

    public function handleForgot(Request $request, Response $response): void
    {
        // Session 7 — send reset email here
        $this->redirect(url('login'));
    }

    public function logout(Request $request, Response $response): void
    {
        // Session 7 — destroy session here
        $this->redirect(url(''));
    }
}
