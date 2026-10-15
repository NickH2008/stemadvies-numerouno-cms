<?php

namespace controllers_admin;

use Router;
use services_admin\AdminStatementsService;

class AdminStatementsController
{
    private AdminStatementsService $statementsService;

    public function __construct(Router $router)
    {
        $this->statementsService = new AdminStatementsService();

        $router->post('/admin/api/statements', [$this, 'store']);
    }

    public function store(): void
    {
        $input = $this->readJson();
        if ($input === null || $this->statementsService->normalizeStatement($input) === null) {
            $this->respond(['success' => false, 'message' => 'Controleer de stelling, categorie, as en weging.'], 422);
            return;
        }

        $id = $this->statementsService->createStatement($input);
        if ($id === false) {
            $this->respond(['success' => false, 'message' => 'Stelling opslaan is niet gelukt.'], 500);
            return;
        }

        $this->respond(['success' => true, 'data' => $this->statementsService->getStatement((int) $id)], 201);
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
