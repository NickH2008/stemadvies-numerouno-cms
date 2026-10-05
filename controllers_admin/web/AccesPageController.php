<?php
namespace controllers_admin\web;
use services\AuthService;

class AccesPageController
{
    private $authService;

    public function __construct($router)
    {
        $this->authService = new AuthService();

        $router->get('/admin/acces', [$this, 'index']);
    }

    public function index()
    {
        $this->authService->requireRole('super_admin');

        $parties = (new \services\PartiesService())->getAllParties();
        $parties = is_array($parties) ? $parties : [];
        include __DIR__ . '/../../admin/acces.php';
    }
}
