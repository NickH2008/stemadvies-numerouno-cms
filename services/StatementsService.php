<?php

namespace services;
use repositories\StatementsRepository;
class StatementsService
{
    private $statementsRepository;

    public function __construct()
    {
        $this->statementsRepository = new StatementsRepository();
    }
    public function getAllStatements()
    {
        return $this->statementsRepository->getAllStatements();
    }
    public function getAllStatementsWithCategory()
    {
        return $this->statementsRepository->getAllStatementsWithCategory();
    }
    public function getActiveStatementsWithCategory()
    {
        return $this->statementsRepository->getActiveStatementsWithCategory();
    }
}
