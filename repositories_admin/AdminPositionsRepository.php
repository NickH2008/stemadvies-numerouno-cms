<?php

namespace repositories_admin;

use controllers_admin\AdminDatabaseController;

class AdminPositionsRepository
{
    private AdminDatabaseController $database;

    public function __construct()
    {
        $this->database = new AdminDatabaseController();
    }

    public function getAll(): array
    {
        return $this->database->read('SELECT party_id, statement_id, position FROM stemwijzer_party_positions');
    }

    public function getStatements(): array
    {
        return $this->database->read(
            'SELECT s.id, s.text, s.is_active, c.name AS category_name
             FROM stemwijzer_statements s
             JOIN stemwijzer_categories c ON c.id = s.category_id
             ORDER BY s.sort_order, s.id'
        );
    }

    public function getParties(): array
    {
        return $this->database->read(
            'SELECT id, name, short_name, is_active FROM stemwijzer_parties ORDER BY sort_order, name'
        );
    }

    public function partyExists(int $id): bool
    {
        return $this->database->read('SELECT id FROM stemwijzer_parties WHERE id = :id', ['id' => $id]) !== [];
    }

    public function getStatementIds(): array
    {
        return array_map('intval', array_column($this->database->read('SELECT id FROM stemwijzer_statements'), 'id'));
    }

    // $positions maps statement_id => position (-1, 0 or 1)
    public function saveForParty(int $partyId, array $positions): bool
    {
        $values = [];
        $params = ['party_id' => $partyId];
        $i = 0;
        foreach ($positions as $statementId => $position) {
            $values[] = "(:party_id, :statement_{$i}, :position_{$i})";
            $params["statement_{$i}"] = $statementId;
            $params["position_{$i}"] = $position;
            $i++;
        }

        return $this->database->execute(
            'INSERT INTO stemwijzer_party_positions (party_id, statement_id, position) VALUES ' . implode(', ', $values) .
            ' ON DUPLICATE KEY UPDATE position = VALUES(position)',
            $params
        );
    }
}
