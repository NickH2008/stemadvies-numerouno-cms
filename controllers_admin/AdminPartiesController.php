<?php

namespace controllers_admin;

use Router;
use services_admin\AdminPartiesService;

class AdminPartiesController
{
    private AdminPartiesService $partiesService;

    public function __construct(Router $router)
    {
        $this->partiesService = new AdminPartiesService();

        $router->get('/admin/api/parties', [$this, 'index']);
        $router->get('/admin/api/parties/{id}', [$this, 'show']);
        $router->post('/admin/api/parties', [$this, 'store']);
        $router->post('/admin/api/parties/{id}', [$this, 'update']);
        $router->put('/admin/api/parties/{id}', [$this, 'update']);
        $router->delete('/admin/api/parties/{id}', [$this, 'destroy']);
    }

    public function index(): void
    {
        $this->respond(['success' => true, 'data' => $this->partiesService->getAllParties()]);
    }

    public function show(string $id): void
    {
        $partyId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($partyId === false) {
            $this->respond(['success' => false, 'message' => 'Ongeldig partij-ID.'], 400);
            return;
        }

        $party = $this->partiesService->getParty($partyId);
        if ($party === null) {
            $this->respond(['success' => false, 'message' => 'Partij niet gevonden.'], 404);
            return;
        }

        $this->respond(['success' => true, 'data' => $party]);
    }

    public function store(): void
    {
        $input = $this->readInput();
        if ($input === null) {
            $this->respond(['success' => false, 'message' => 'Controleer de partijnaam, afkorting en overige velden.'], 422);
            return;
        }

        $upload = $this->partiesService->storeLogoUpload($_FILES['logo'] ?? null);
        if ($upload['error'] !== null) {
            $this->respond(['success' => false, 'message' => $upload['error']], 422);
            return;
        }
        if ($upload['path'] !== null) {
            $input['logo_path'] = $upload['path'];
        }

        if ($this->partiesService->normalizeParty($input) === null) {
            $this->partiesService->removeUploadedLogo($upload['path']);
            $this->respond(['success' => false, 'message' => 'Controleer de partijnaam, afkorting en overige velden.'], 422);
            return;
        }

        $id = $this->partiesService->createParty($input);
        if ($id === false) {
            $this->partiesService->removeUploadedLogo($upload['path']);
            $this->respond(['success' => false, 'message' => 'Partij opslaan is niet gelukt.'], 500);
            return;
        }

        $this->respond(['success' => true, 'data' => $this->partiesService->getParty((int) $id)], 201);
    }

    public function update(string $id): void
    {
        $partyId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $input = $this->readInput();
        if ($partyId === false || $input === null) {
            $this->respond(['success' => false, 'message' => 'Controleer het partij-ID en de partijgegevens.'], 422);
            return;
        }

        $currentParty = $this->partiesService->getParty($partyId);
        if ($currentParty === null) {
            $this->respond(['success' => false, 'message' => 'Partij niet gevonden.'], 404);
            return;
        }

        $upload = $this->partiesService->storeLogoUpload($_FILES['logo'] ?? null);
        if ($upload['error'] !== null) {
            $this->respond(['success' => false, 'message' => $upload['error']], 422);
            return;
        }
        $input['logo_path'] = $upload['path'] ?? ($input['logo_path'] ?? $currentParty['logo_path']);

        if ($this->partiesService->normalizeParty($input) === null) {
            $this->partiesService->removeUploadedLogo($upload['path']);
            $this->respond(['success' => false, 'message' => 'Controleer het partij-ID en de partijgegevens.'], 422);
            return;
        }

        if (!$this->partiesService->updateParty($partyId, $input)) {
            $this->partiesService->removeUploadedLogo($upload['path']);
            $this->respond(['success' => false, 'message' => 'Partij niet gevonden of wijzigen is niet gelukt.'], 404);
            return;
        }

        if ($upload['path'] !== null) {
            $this->partiesService->removeUploadedLogo($currentParty['logo_path'] ?? null);
        }
        $this->respond(['success' => true, 'data' => $this->partiesService->getParty($partyId)]);
    }

    public function destroy(string $id): void
    {
        $partyId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($partyId === false) {
            $this->respond(['success' => false, 'message' => 'Ongeldig partij-ID.'], 400);
            return;
        }

        if (!$this->partiesService->deleteParty($partyId)) {
            $this->respond(['success' => false, 'message' => 'Partij niet gevonden of verwijderen is niet gelukt.'], 404);
            return;
        }

        $this->respond(['success' => true]);
    }

    private function readInput(): ?array
    {
        if (str_starts_with($_SERVER['CONTENT_TYPE'] ?? '', 'multipart/form-data')) {
            return $_POST;
        }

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
