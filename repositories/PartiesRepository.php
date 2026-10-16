<?php

namespace repositories;

use controllers\DatabaseController;

class PartiesRepository
{
    private DatabaseController $DB;

    public function __construct()
    {
        $this->DB = new DatabaseController();
    }
   public function getAllParties()
    {

        $query = "SELECT * FROM parties";
        $result = $this->DB->read($query);
        return $result;
    }
    public function getAllPositions(): array
    {
        $sql = "SELECT pp.party_id, pp.statement_id, pp.position
            FROM party_positions pp
            JOIN statements s ON s.id = pp.statement_id
            WHERE s.is_active = 1";

        $rows = $this->DB->read($sql, []) ?: [];

        $positions = [];
        foreach ($rows as $row) {
            $positions[(int)$row['party_id']][(int)$row['statement_id']] = (int)$row['position'];
        }

        return $positions;
    }

    public function getPositionsByParty(int $partyId): array
    {
        $sql = "SELECT pp.statement_id, pp.position
            FROM party_positions pp
            JOIN statements s ON s.id = pp.statement_id
            WHERE s.is_active = 1 AND pp.party_id = :party_id";

        $rows = $this->DB->read($sql, ['party_id' => $partyId]) ?: [];

        return array_map(fn($row) => [
            'statement_id' => (int)$row['statement_id'],
            'position'     => (int)$row['position'],
        ], $rows);
    }
}