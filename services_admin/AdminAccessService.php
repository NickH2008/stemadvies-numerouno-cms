<?php

namespace services_admin;

use repositories_admin\AdminAccessRepository;

class AdminAccessService
{
    private AdminAccessRepository $accessRepository;

    public function __construct()
    {
        $this->accessRepository = new AdminAccessRepository();
    }

    public function getAllAccess(): array
    {
        return $this->accessRepository->getAll();
    }

    public function saveAccess(int $partyId, array $input): array|false|null
    {
        $usernameInput = $input['username'] ?? null;
        $passwordInput = $input['password'] ?? null;
        $activeInput = $input['is_active'] ?? 1;

        if (!is_string($usernameInput) || !is_string($passwordInput)) {
            return null;
        }

        $username = trim($usernameInput);
        $password = $passwordInput;
        if ($username === '' || mb_strlen($username, 'UTF-8') > 50 || strlen($password) < 8 || strlen($password) > 255) {
            return null;
        }

        if (!in_array($activeInput, [0, 1, '0', '1', false, true], true)) {
            return null;
        }

        if ($this->accessRepository->getPartyAccess($partyId) === null) {
            return null;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        if ($passwordHash === false) {
            return false;
        }

        if (!$this->accessRepository->saveAccess($partyId, $username, $passwordHash, (int) $activeInput)) {
            return false;
        }

        $access = $this->accessRepository->getPartyAccess($partyId);
        if ($access === null) {
            return false;
        }

        return [
            'party_id' => (int) $access['party_id'],
            'account_id' => (int) $access['account_id'],
            'username' => (string) $access['username'],
            'is_active' => (int) $access['account_is_active'],
            'last_login_at' => $access['last_login_at'],
        ];
    }
}