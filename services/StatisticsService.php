<?php

namespace services;

use repositories\PartiesRepository;
use repositories\StatisticsRepository;

class StatisticsService
{
    private StatisticsRepository $repository;
    private PartiesRepository $partiesRepository;

    public function __construct()
    {
        $this->repository = new StatisticsRepository();
        $this->partiesRepository = new PartiesRepository();
    }

    public function saveSubmission(float $x, float $y, ?string $quadrant, ?int $topPartyId, array $answers): int
    {
        return $this->repository->saveSubmission($x, $y, $quadrant, $topPartyId, $answers);
    }

    public function getAverageCoordinates(): ?array
    {
        return $this->repository->getAverageCoordinates();
    }

    public function resetSubmissions(): bool
    {
        return $this->repository->resetSubmissions();
    }

    public function getFullDashboardData(): array
    {
        $overview = $this->repository->getOverview();
        $radar = $this->repository->getRadarData();
        $statements = $this->repository->getStatementStatistics();
        $coordinates = $this->repository->getAllCoordinates(1000);
        $parties = $this->partiesRepository->getPartyCoordinates();

        return [
            'overview' => $overview,
            'radar' => $radar,
            'statements' => $statements,
            'voter_points' => $coordinates,
            'party_points' => $parties,
        ];
    }
}
