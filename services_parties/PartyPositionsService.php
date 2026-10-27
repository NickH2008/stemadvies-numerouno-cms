<?php

namespace services_parties;

use repositories_parties\PartyPositionsRepository;

class PartyPositionsService
{
    private PartyPositionsRepository $repository;

    public function __construct()
    {
        $this->repository = new PartyPositionsRepository();
    }

    public function getStatementsForParty(int $partyId): array
    {
        return $this->repository->getStatementsForParty($partyId);
    }

    public function savePositions(int $partyId, mixed $input): bool
    {
        if (!is_array($input) || $input === []) {
            return false;
        }

        $activeIds = $this->repository->getActiveStatementIds();
        $normalized = [];

        foreach ($input as $statementId => $position) {
            $id = filter_var(
                $statementId,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            $value = filter_var($position, FILTER_VALIDATE_INT);

            if (
                $id === false ||
                !in_array($id, $activeIds, true) ||
                !in_array($value, [-1, 0, 1], true)
            ) {
                return false;
            }

            $normalized[$id] = $value;
        }

        if (count($normalized) !== count($activeIds)) {
            return false;
        }

        return $this->repository->saveForParty($partyId, $normalized);
    }
}
