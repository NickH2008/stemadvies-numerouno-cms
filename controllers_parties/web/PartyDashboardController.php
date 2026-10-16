<?php

namespace controllers_parties\web;

use services\AuthService;

class PartyDashboardController
{
    private $authService;

    public function __construct($router)
    {
        $this->authService = new AuthService();

        $router->get('/partij', [$this, 'index']);
    }

    public function index()
    {
        $this->authService->requireRole('party');

        $username = $_SESSION['user']['username'];
        include __DIR__ . '/../../parties/Home_party.php';
    }
}
