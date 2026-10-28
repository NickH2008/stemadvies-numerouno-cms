<?php

namespace repositories_admin;

use controllers_admin\AdminDatabaseController;

class AdminAccessRepository
{
    private AdminDatabaseController $database;

    public function __construct()
    {
        $this->database = new AdminDatabaseController();
    }

    public function getAll(): array
    {
        return $this->database->read(
            'SELECT p.id AS party_id, p.name, p.short_name, p.logo_path,
                    u.id AS account_id, u.username, u.is_active AS account_is_active, u.last_login_at
             FROM stemwijzer_parties p
             LEFT JOIN stemwijzer_users u ON u.party_id = p.id
             ORDER BY p.sort_order, p.name'
        );
    }

    public function getPartyAccess(int $partyId): ?array
    {
        $access = $this->database->read(
            'SELECT p.id AS party_id, p.name, p.short_name, p.logo_path,
                    u.id AS account_id, u.username, u.is_active AS account_is_active, u.last_login_at
             FROM stemwijzer_parties p
             LEFT JOIN stemwijzer_users u ON u.party_id = p.id
             WHERE p.id = :party_id',
            ['party_id' => $partyId]
        );

        return $access[0] ?? null;
    }

    public function saveAccess(int $partyId, string $username, string $passwordHash, int $isActive): bool
    {
        $existing = $this->database->read(
            'SELECT id FROM stemwijzer_users WHERE party_id = :party_id',
            ['party_id' => $partyId]
        );

        if ($existing !== []) {
            return $this->database->save(
                'UPDATE stemwijzer_users
                 SET username = :username, password_hash = :password_hash, is_active = :is_active
                 WHERE party_id = :party_id',
                [
                    'party_id' => $partyId,
                    'username' => $username,
                    'password_hash' => $passwordHash,
                    'is_active' => $isActive,
                ]
            );
        }

        return $this->database->save(
            "INSERT INTO stemwijzer_users (role_id, party_id, username, password_hash, is_active)
             SELECT id, :party_id, :username, :password_hash, :is_active
             FROM stemwijzer_roles WHERE name = 'party'",
            [
                'party_id' => $partyId,
                'username' => $username,
                'password_hash' => $passwordHash,
                'is_active' => $isActive,
            ]
        );
    }
}