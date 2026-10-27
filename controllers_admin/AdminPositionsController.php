<?php

namespace controllers_admin;

use Router;
use services_admin\AdminPositionsService;

class AdminPositionsController
{
    private AdminPositionsService $positionsService;

    public function __construct(Router $router)
    {
        $this->positionsService = new AdminPositionsService();

        $router->post('/admin/api/positions', [$this, 'store']);
    }

    public function store(): void
    {
        $this->respond([
            'success' => false,
            'message' => 'Standpunten kunnen alleen worden bekeken en niet aangepast.',
        ], 403);
    }

    private function respond(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    }
}
