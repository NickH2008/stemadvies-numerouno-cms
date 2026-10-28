<?php

namespace controllers_admin\web;

use repositories_admin\AdminAccessRepository;

class ToegangPageController
{
    private AdminAccessRepository $accessRepository;

    public function __construct($router)
    {
        $this->accessRepository = new AdminAccessRepository();
        $router->get('/admin/access', [$this, 'index']);
    }

    public function index(): void
    {
        if (($_SESSION['user']['role'] ?? null) !== 'super_admin') {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $accounts = $this->accessRepository->getAll();
        include __DIR__ . '/../../admin/access.php';
    }
}