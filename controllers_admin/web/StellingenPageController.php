<?php
namespace controllers_admin\web;
use services\AuthService;
use services\StatementsService;

class StellingenPageController
{
    private $authService;
    private $statementsService;

    public function __construct($router)
    {
        $this->authService = new AuthService();
        $this->statementsService = new StatementsService();

        $router->get('/admin/stellingen', [$this, 'index']);
    }

    public function index()
    {
        $this->authService->requireRole('super_admin');

        $statements = $this->statementsService->getAllStatementsWithCategory();
        include __DIR__ . '/../../admin/stellingen.php';
    }
}
