<?php

namespace controllers_admin;

use Router;
use services_admin\AdminAccessService;

class AdminAccessController
{
    private AdminAccessService $accessService;

    public function __construct(Router $router)
    {
        $this->accessService = new AdminAccessService();

        $router->get('/admin/api/access', [$this, 'index']);
        $router->put('/admin/api/access/{partyId}', [$this, 'update']);
    }

    public function index(): void
    {
        $this->respond(['success' => true, 'data' => $this->accessService->getAllAccess()]);
    }

    public function update(string $id): void
    {
        $partyId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $input = json_decode(file_get_contents('php://input'), true);
        if ($partyId === false || !is_array($input)) {
            $this->respond(['success' => false, 'message' => 'Ongeldige accountgegevens.'], 422);
            return;
        }

        $access = $this->accessService->saveAccess($partyId, $input);
        if ($access === null) {
            $this->respond(['success' => false, 'message' => 'Controleer de gebruikersnaam en het wachtwoord (minimaal 8 tekens).'], 422);
            return;
        }
        if ($access === false) {
            $this->respond(['success' => false, 'message' => 'Toegang opslaan is niet gelukt. Controleer of de gebruikersnaam al bestaat.'], 409);
            return;
        }

        $this->respond(['success' => true, 'data' => $access]);
    }

    private function respond(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    }
}