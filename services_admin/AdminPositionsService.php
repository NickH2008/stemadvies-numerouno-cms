<?php

namespace services_admin;

use repositories_admin\AdminPositionsRepository;

class AdminPositionsService
{
    private AdminPositionsRepository $positionsRepository;

    public function __construct()
    {
        $this->positionsRepository = new AdminPositionsRepository();
    }

    public function getStatements(): array
    {
        return $this->positionsRepository->getStatements();
    }

    public function getParties(): array
    {
        return $this->positionsRepository->getParties();
    }

    // Returns [party_id => [statement_id => position]]
    public function getPositionsByParty(): array
    {
        $map = [];
        foreach ($this->positionsRepository->getAll() as $row) {
            $map[(int) $row['party_id']][(int) $row['statement_id']] = (int) $row['position'];
        }
        return $map;
    }

    // Returns [statement_id => position] or null when the input is invalid
    public function normalizePositions(array $input): ?array
    {
        $partyId = filter_var($input['party_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $positions = $input['positions'] ?? null;
        if ($partyId === false || !is_array($positions) || $positions === []) {
            return null;
        }

        $statementIds = $this->positionsRepository->getStatementIds();
        $normalized = [];
        foreach ($positions as $statementId => $position) {
            $statementId = filter_var($statementId, FILTER_VALIDATE_INT);
            $position = filter_var($position, FILTER_VALIDATE_INT);
            if ($statementId === false || !in_array($statementId, $statementIds, true) || !in_array($position, [-1, 0, 1], true)) {
                return null;
            }
            $normalized[$statementId] = $position;
        }

        return $normalized;
    }

    public function savePositions(array $input): bool
    {
        $positions = $this->normalizePositions($input);
        $partyId = (int) ($input['party_id'] ?? 0);
        if ($positions === null || !$this->positionsRepository->partyExists($partyId)) {
            return false;
        }

        return $this->positionsRepository->saveForParty($partyId, $positions);
    }
}
