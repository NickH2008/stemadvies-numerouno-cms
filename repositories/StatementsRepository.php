<?php

namespace repositories;

use controllers\DatabaseController;

class StatementsRepository
{
    private DatabaseController $DB;

    public function __construct()
    {
        $this->DB = new DatabaseController();
    }

    public function getAllStatements()
    {
        $query = "SELECT * FROM statements";
        $result = $this->DB->read($query);
        return $result;
    }

}
