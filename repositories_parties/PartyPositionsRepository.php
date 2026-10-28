<?php

namespace repositories_parties;

use PDO;
use PDOException;

class PartyPositionsRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $config = require __DIR__ . '/../config/db_config.php';

        $dsn = "mysql:host={$config['servername']};dbname={$config['dbname']};charset=utf8mb4";

        $this->pdo = new PDO(
            $dsn,
            $config['username'],
            $config['password'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }

    public function getStatementsForParty(int $partyId): array
    {
        $sql = 'SELECT
            s.id,
            s.text,
            s.is_active,
            c.name AS category_name,
            pp.position
        FROM stemwijzer_statements s
        JOIN stemwijzer_categories c ON c.id = s.category_id
        LEFT JOIN stemwijzer_party_positions pp
            ON pp.statement_id = s.id
            AND pp.party_id = :party_id
        WHERE s.is_active = 1
        ORDER BY s.sort_order, s.id';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['party_id' => $partyId]);

        return $stmt->fetchAll();
    }

    public function saveForParty(int $partyId, array $positions): bool
    {
        try {
            $this->pdo->beginTransaction();

            $sql = '
                INSERT INTO stemwijzer_party_positions
                    (party_id, statement_id, position)
                VALUES
                    (:party_id, :statement_id, :position)
                ON DUPLICATE KEY UPDATE
                    position = VALUES(position)
            ';

            $stmt = $this->pdo->prepare($sql);

            foreach ($positions as $statementId => $position) {
                $stmt->execute([
                    'party_id' => $partyId,
                    'statement_id' => $statementId,
                    'position' => $position,
                ]);
            }

            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            error_log('Party positions save failed: ' . $e->getMessage());
            return false;
        }
    }

    public function getActiveStatementIds(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id FROM stemwijzer_statements WHERE is_active = 1'
        );

        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }
}
