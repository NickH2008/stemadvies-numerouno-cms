<?php
namespace controllers_admin\web;

use services\AuthService;
use services_admin\AdminPositionsService;

class StandpuntenPageController
{
    private $authService;
    private $positionsService;

    public function __construct($router)
    {
        $this->authService = new AuthService();
        $this->positionsService = new AdminPositionsService();

        $router->get('/admin/standpunten', [$this, 'index']);
    }

    public function index()
    {
        $this->authService->requireRole('super_admin');

        $statements = $this->positionsService->getStatements();
        $parties = $this->positionsService->getParties();
        $positions = $this->positionsService->getPositionsByParty();
        include __DIR__ . '/../../admin/standpunten.php';
    }
}
