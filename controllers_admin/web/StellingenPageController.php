<?php
namespace controllers_admin\web;
use services\AuthService;
use services\StatementsService;
use services_admin\AdminStatementsService;

class StellingenPageController
{
    private $authService;
    private $statementsService;
    private $adminStatementsService;

    public function __construct($router)
    {
        $this->authService = new AuthService();
        $this->statementsService = new StatementsService();
        $this->adminStatementsService = new AdminStatementsService();

        $router->get('/admin/stellingen', [$this, 'index']);
    }

    public function index()
    {
        $this->authService->requireRole('super_admin');

        $statements = $this->statementsService->getAllStatementsWithCategory();
        $categories = $this->adminStatementsService->getCategories();
        $axes = $this->adminStatementsService->getAxes();
        include __DIR__ . '/../../admin/stellingen.php';
    }
}
