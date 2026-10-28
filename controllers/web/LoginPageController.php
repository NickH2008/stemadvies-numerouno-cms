<?php

namespace controllers\web;

use services\AuthService;

class LoginPageController
{
    private $authService;

    public function __construct($router)
    {
        $this->authService = new AuthService();

        $router->get('/login', [$this, 'index']);
        $router->post('/login', [$this, 'login']);
        $router->get('/logout', [$this, 'logout']);
    }

    public function index()
    {
        if (isset($_SESSION['user'])) {
            $this->redirectByRole($_SESSION['user']['role']);
        }

        $error = null;
        $username = '';
        $csrfToken = $this->csrfToken();
        include __DIR__ . '/../../parties/login.php';
    }

    public function login()
    {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!hash_equals($this->csrfToken(), $_POST['csrf_token'] ?? '')) {
            $error = 'Je sessie is verlopen, probeer het opnieuw.';
            $csrfToken = $this->csrfToken();
            include __DIR__ . '/../../parties/login.php';
            return;
        }

        $user = $this->authService->login($username, $password);

        if ($user === null) {
            $error = 'Onjuiste gebruikersnaam of wachtwoord.';
            $csrfToken = $this->csrfToken();
            include __DIR__ . '/../../parties/login.php';
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'role' => $user['role'],
            'party_id' => $user['party_id'],
            'logo_path' => $user['logo_path'],
        ];

        $this->redirectByRole($user['role']);
    }

    public function logout()
    {
        $this->authService->logout();
        header('Location: ' . BASE_PATH . '/login');
        exit;
    }

    private function redirectByRole(string $role): void
    {
        header('Location: ' . BASE_PATH . ($role === 'super_admin' ? '/admin/admin-dashboard' : '/partij'));
        exit;
    }

    private function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}
