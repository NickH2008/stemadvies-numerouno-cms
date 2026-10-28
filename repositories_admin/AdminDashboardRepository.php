<?php

namespace repositories_admin;

use controllers_admin\AdminDatabaseController;

class AdminDashboardRepository
{
    private AdminDatabaseController $database;

    public function __construct()
    {
        $this->database = new AdminDatabaseController();
    }

    public function getPositionCount(): int
    {
        $result = $this->database->read('SELECT COUNT(DISTINCT statement_id) AS total FROM stemwijzer_party_positions');

        return (int) ($result[0]['total'] ?? 0);
    }
}