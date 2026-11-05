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

        $query = "SELECT * FROM stemwijzer_parties";
        $result = $this->DB->read($query);
        return $result;
    }
    public function getAllPositions(): array
    {
        $sql = "SELECT pp.party_id, pp.statement_id, pp.position
            FROM stemwijzer_party_positions pp
            JOIN stemwijzer_statements s ON s.id = pp.statement_id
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
            FROM stemwijzer_party_positions pp
            JOIN stemwijzer_statements s ON s.id = pp.statement_id
            WHERE s.is_active = 1 AND pp.party_id = :party_id";

        $rows = $this->DB->read($sql, ['party_id' => $partyId]) ?: [];

        return array_map(fn($row) => [
            'statement_id' => (int)$row['statement_id'],
            'position'     => (int)$row['position'],
        ], $rows);
    }

    public function getPartyCoordinates(): array
    {
        $sql = "SELECT p.id, p.name, p.short_name, p.logo_path, c.axis_id, c.coordinate
            FROM stemwijzer_parties p
            LEFT JOIN (
                SELECT
                    pp.party_id,
                    s.axis_id,
                    SUM(pp.position * s.axis_dir * s.weight) / SUM(s.weight) AS coordinate
                FROM stemwijzer_party_positions pp
                JOIN stemwijzer_statements s ON s.id = pp.statement_id
                WHERE s.is_active = 1
                GROUP BY pp.party_id, s.axis_id
            ) c ON c.party_id = p.id
            WHERE p.is_active = 1
            ORDER BY p.sort_order, p.id";

        $rows = $this->DB->read($sql, []) ?: [];

        // Merge the two axis rows per party into one entry; missing axes stay at 0 (the centre).
        $parties = [];
        foreach ($rows as $row) {
            $id = (int)$row['id'];
            if (!isset($parties[$id])) {
                $parties[$id] = [
                    'id'         => $id,
                    'name'       => $row['name'],
                    'short_name' => $row['short_name'],
                    'logo_path'  => $row['logo_path'],
                    'x'          => 0.0,
                    'y'          => 0.0,
                ];
            }

            if ((int)$row['axis_id'] === 1) {
                $parties[$id]['x'] = (float)$row['coordinate'];
            } elseif ((int)$row['axis_id'] === 2) {
                $parties[$id]['y'] = (float)$row['coordinate'];
            }
        }

        return array_values($parties);
    }
}