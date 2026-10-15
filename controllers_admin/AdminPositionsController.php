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
        $input = $this->readJson();
        if ($input === null || $this->positionsService->normalizePositions($input) === null) {
            $this->respond(['success' => false, 'message' => 'Kies een geldige partij en standpunten.'], 422);
            return;
        }

        if (!$this->positionsService->savePositions($input)) {
            $this->respond(['success' => false, 'message' => 'Standpunten opslaan is niet gelukt.'], 500);
            return;
        }

        $this->respond(['success' => true]);
    }

    private function readJson(): ?array
    {
        $data = json_decode(file_get_contents('php://input'), true);
        return is_array($data) ? $data : null;
    }

    private function respond(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    }
}
