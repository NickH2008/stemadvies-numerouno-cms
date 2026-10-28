<?php

namespace repositories;

use controllers\DatabaseController;

class AuthRepository
{
    private DatabaseController $DB;

    public function __construct()
    {
        $this->DB = new DatabaseController();
    }

    public function findByUsername(string $username): ?array
    {
        $query = "SELECT u.id, u.username, u.password_hash, u.is_active, u.party_id, p.logo_path, r.name AS role
                  FROM stemwijzer_users u
                  JOIN stemwijzer_roles r ON r.id = u.role_id
                  LEFT JOIN stemwijzer_parties p ON p.id = u.party_id
                  WHERE u.username = :username
                  LIMIT 1";
        $result = $this->DB->read($query, ['username' => $username]);
        return $result[0] ?? null;
    }

    public function updateLastLogin(int $id): bool
    {
        $query = "UPDATE stemwijzer_users SET last_login_at = CURRENT_TIMESTAMP WHERE id = :id";
        return $this->DB->save($query, ['id' => $id]);
    }

}
