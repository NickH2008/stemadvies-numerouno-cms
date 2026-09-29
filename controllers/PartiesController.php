<?php

namespace controllers;

use services\PartiesService;

class PartiesController
{
    private $partiesService;

    public function __construct()
    {
        $this->partiesService = new PartiesService();
    }

    public function getAllParties()
    {

        return $this->partiesService->getAllParties();

    }
}