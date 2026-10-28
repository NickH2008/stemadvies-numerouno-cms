<?php

namespace repositories;

use controllers\DatabaseController;

class CategoriesRepository
{
    private DatabaseController $DB;

    public function __construct()
    {
        $this->DB = new DatabaseController();
    }
    public function getAllCategories()
    {

        $query = "SELECT * FROM stemwijzer_categories";
        $result = $this->DB->read($query);
        return $result;
    }

}