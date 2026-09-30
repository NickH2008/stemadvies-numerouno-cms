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

    public function getAllStatementsWithCategory()
    {
        $query = "SELECT s.*, c.name AS category_name
                  FROM statements s
                  JOIN categories c ON c.id = s.category_id
                  ORDER BY s.sort_order, s.id";
        $result = $this->DB->read($query);
        return $result;
    }

}
