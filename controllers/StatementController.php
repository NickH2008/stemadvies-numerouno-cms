<?php

namespace controllers;
use services\StatementsService;
class StatementController
{
    private $StatementsService;

    public function __construct()
    {
        $this->StatementsService = new StatementsService();
    }

    public function getAllStatements()
    {

        return $this->StatementsService->getAllStatements();

    }
}