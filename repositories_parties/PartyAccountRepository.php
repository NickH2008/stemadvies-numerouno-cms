<?php

namespace repositories_parties;

use controllers\DatabaseController;

class PartyAccountRepository
{
    private DatabaseController $DB;

    public function __construct()
    {
        $this->DB = new DatabaseController();
    }

    public function getParty(int $partyId): ?array
    {
        $result = $this->DB->read(
            'SELECT id, name, short_name, website, logo_path FROM stemwijzer_parties WHERE id = :id LIMIT 1',
            ['id' => $partyId]
        );
        return $result[0] ?? null;
    }

    public function updateParty(int $partyId, array $party): bool
    {
        return $this->DB->save(
            'UPDATE stemwijzer_parties SET name = :name, short_name = :short_name, website = :website WHERE id = :id',
            [...$party, 'id' => $partyId]
        );
    }

    public function updateLogo(int $partyId, string $logoPath): bool
    {
        return $this->DB->save(
            'UPDATE stemwijzer_parties SET logo_path = :logo_path WHERE id = :id',
            ['logo_path' => $logoPath, 'id' => $partyId]
        );
    }

    public function getUser(int $userId): ?array
    {
        $result = $this->DB->read(
            'SELECT id, username, password_hash, last_login_at FROM stemwijzer_users WHERE id = :id LIMIT 1',
            ['id' => $userId]
        );
        return $result[0] ?? null;
    }

    public function usernameTaken(string $username, int $exceptUserId): bool
    {
        $result = $this->DB->read(
            'SELECT id FROM stemwijzer_users WHERE username = :username AND id <> :id LIMIT 1',
            ['username' => $username, 'id' => $exceptUserId]
        );
        return !empty($result);
    }

    public function updateUsername(int $userId, string $username): bool
    {
        return $this->DB->save(
            'UPDATE stemwijzer_users SET username = :username WHERE id = :id',
            ['username' => $username, 'id' => $userId]
        );
    }

    public function updatePassword(int $userId, string $passwordHash): bool
    {
        return $this->DB->save(
            'UPDATE stemwijzer_users SET password_hash = :password_hash WHERE id = :id',
            ['password_hash' => $passwordHash, 'id' => $userId]
        );
    }
}
