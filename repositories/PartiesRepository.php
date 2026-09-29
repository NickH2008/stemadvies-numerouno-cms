<?php

namespace repositories;

use controllers\DatabaseController;

class PartiesRepository
{
    private DatabaseController $DB;

    public function __construct()
    {
        $this->DB = new DatabaseController();
    }
   public function getAllParties()
    {

        $query = "SELECT * FROM parties";
        $result = $this->DB->read($query);
        return $result;
    }

}