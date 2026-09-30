<?php

namespace controllers_admin;

use services\AuthService;

class AdminPageController
{
    private $authService;

    public function __construct($router)
    {
        $this->authService = new AuthService();

        $router->get('/admin', [$this, 'index']);
    }

    public function index()
    {
        $this->authService->requireRole('super_admin');

        $username = $_SESSION['user']['username'];
        include __DIR__ . '/../admin/Home_admin.php';
    }
}
