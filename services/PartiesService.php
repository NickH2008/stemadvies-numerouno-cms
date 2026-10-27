<?php

namespace services;
use repositories\PartiesRepository;
class PartiesService
{
    private $partiesRepository;

    public function __construct()
    {
        $this->partiesRepository = new PartiesRepository();
    }
    public function getAllParties()
    {
        return $this->partiesRepository->getAllParties();
    }
    public function getPositionsByParty(int $partyId)
    {
        return $this->partiesRepository->getPositionsByParty($partyId);
    }
    public function getPartyCoordinates()
    {
        return $this->partiesRepository->getPartyCoordinates();
    }
}