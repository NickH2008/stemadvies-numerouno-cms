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

        $router->get('/admin/api/statements/{id}', [$this, 'show']);

        $router->put('/admin/api/statements/{id}', [$this, 'update']);

        $router->delete('/admin/api/statements/{id}', [$this, 'destroy']);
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

        $this->respond(['success' => true, 'data' => $this->statementsService->getStatement((int)$id)], 201);
    }

    public function show(int $id): void
    {
        $statement = $this->statementsService->getStatement($id);

        if ($statement === null || $statement === false) {
            $this->respond([
                'success' => false,
                'message' => 'Stelling niet gevonden.'
            ], 404);
            return;
        }

        $this->respond([
            'success' => true,
            'data' => $statement
        ]);
    }

    public function update(int $id): void
    {
        $input = $this->readJson();

        if (
            $input === null ||
            $this->statementsService->normalizeStatement($input) === null
        ) {
            $this->respond([
                'success' => false,
                'message' => 'Controleer de stelling, categorie, as en weging.'
            ], 422);
            return;
        }

        $updated = $this->statementsService->updateStatement($id, $input);

        if (!$updated) {
            $this->respond([
                'success' => false,
                'message' => 'Stelling bijwerken is niet gelukt.'
            ], 500);
            return;
        }

        $this->respond([
            'success' => true,
            'data' => $this->statementsService->getStatement($id)
        ]);
    }

    public function destroy(int $id): void
    {
        $deleted = $this->statementsService->deleteStatement($id);

        if (!$deleted) {
            $this->respond([
                'success' => false,
                'message' => 'Stelling verwijderen is niet gelukt.'
            ], 500);
            return;
        }

        $this->respond([
            'success' => true,
            'message' => 'Stelling verwijderd.'
        ]);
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
