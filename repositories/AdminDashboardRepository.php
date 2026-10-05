<?php

namespace repositories;

use controllers\DatabaseController;

class AdminDashboardRepository
{
    private DatabaseController $database;

    public function __construct()
    {
        $this->database = new DatabaseController();
    }

    public function getPositionCount(): int
    {
        $result = $this->database->read('SELECT COUNT(*) AS total FROM party_positions');

        return (int) ($result[0]['total'] ?? 0);
    }
}