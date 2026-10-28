<?php

namespace controllers_parties\web;

use services\AuthService;
use services_parties\PartyAccountService;
use services_parties\PartyPositionsService;

class PartyDashboardController
{
    private $authService;
    private $accountService;
    private PartyPositionsService $positionsService;

    public function __construct($router)
    {
        $this->authService = new AuthService();
        $this->accountService = new PartyAccountService();
        $this->positionsService = new PartyPositionsService();

        $router->get('/partij', [$this, 'index']);
        $router->get('/partij_standpunten', [$this, 'standpunten']);

        $router->post('/partij/standpunten', [$this, 'saveStandpunten']);
        $router->post('/partij/gegevens', [$this, 'updateParty']);
        $router->post('/partij/logo', [$this, 'updateLogo']);
        $router->post('/partij/gebruikersnaam', [$this, 'updateUsername']);
        $router->post('/partij/wachtwoord', [$this, 'updatePassword']);
    }

    public function index()
    {
        $this->authService->requireRole('party');

        $party = $this->accountService->getParty((int)$_SESSION['user']['party_id']);
        $user = $this->accountService->getUser((int)$_SESSION['user']['id']);

        if ($party === null || $user === null) {
            $this->authService->logout();
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $username = $user['username'];
        $logoUrl = $this->accountService->logoUrl($party['logo_path']);
        $csrfToken = $this->csrfToken();
        $flash = $_SESSION['party_flash'] ?? null;
        unset($_SESSION['party_flash']);

        include __DIR__ . '/../../parties/Home_party.php';
    }


    public function standpunten()
    {
        $this->authService->requireRole('party');

        $partyId = (int)$_SESSION['user']['party_id'];

        $party = $this->accountService->getParty($partyId);
        $user = $this->accountService->getUser(
            (int)$_SESSION['user']['id']
        );

        if ($party === null || $user === null) {
            $this->authService->logout();
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $username = $user['username'];
        $logoUrl = $this->accountService->logoUrl($party['logo_path']);
        $csrfToken = $this->csrfToken();

        $flash = $_SESSION['party_flash'] ?? null;
        unset($_SESSION['party_flash']);

        $statements = $this->positionsService
            ->getStatementsForParty($partyId);

        include __DIR__ . '/../../parties/partij_standpunten.php';
    }


    public function saveStandpunten(): void
    {
        $this->guardPost();

        $partyId = (int)$_SESSION['user']['party_id'];
        $positions = $_POST['positions'] ?? null;

        $saved = $this->positionsService->savePositions(
            $partyId,
            $positions
        );

        $_SESSION['party_flash'] = [
            'section' => 'top',
            'type' => $saved ? 'success' : 'error',
            'message' => $saved
                ? 'Opties opgeslagen!'
                : 'Standpunten opslaan is niet gelukt. Controleer je keuzes en probeer het opnieuw.',
        ];

        header('Location: ' . BASE_PATH . '/partij_standpunten');
        exit;
    }


    public function updateParty()
    {
        $this->guardPost();
        $error = $this->accountService->updateParty((int)$_SESSION['user']['party_id'], $_POST);
        $this->finish('gegevens', $error, 'Je partijgegevens zijn opgeslagen.');
    }

    public function updateLogo()
    {
        $this->guardPost();
        $error = $this->accountService->updateLogo((int)$_SESSION['user']['party_id'], $_FILES['logo'] ?? null);
        $this->finish('gegevens', $error, 'Je logo is bijgewerkt.');
    }

    public function updateUsername()
    {
        $this->guardPost();
        $userId = (int)$_SESSION['user']['id'];
        $error = $this->accountService->updateUsername($userId, (string)($_POST['username'] ?? ''));

        if ($error === null) {
            $_SESSION['user']['username'] = $this->accountService->getUser($userId)['username'];
        }
        $this->finish('inloggen', $error, 'Je gebruikersnaam is gewijzigd.');
    }

    public function updatePassword()
    {
        $this->guardPost();
        $error = $this->accountService->updatePassword(
            (int)$_SESSION['user']['id'],
            (string)($_POST['current_password'] ?? ''),
            (string)($_POST['new_password'] ?? ''),
            (string)($_POST['confirm_password'] ?? '')
        );

        if ($error === null) {
            session_regenerate_id(true);
        }
        $this->finish('inloggen', $error, 'Je wachtwoord is gewijzigd.');
    }

    private function guardPost(): void
    {
        $this->authService->requireRole('party');

        if (!hash_equals($this->csrfToken(), $_POST['csrf_token'] ?? '')) {
            $this->finish('', 'Je sessie is verlopen, probeer het opnieuw.', '');
        }
    }

    // Post/Redirect/Get: store the result for the next page load and go back to the dashboard
    private function finish(string $section, ?string $error, string $success): void
    {
        $_SESSION['party_flash'] = [
            'section' => $section,
            'type' => $error === null ? 'success' : 'error',
            'message' => $error ?? $success,
        ];
        header('Location: ' . BASE_PATH . '/partij' . ($section !== '' ? '#' . $section : ''));
        exit;
    }

    private function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}
