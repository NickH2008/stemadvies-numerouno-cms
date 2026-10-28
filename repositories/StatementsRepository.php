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
        $query = "SELECT * FROM stemwijzer_statements";
        $result = $this->DB->read($query);
        return $result;
    }

    public function getAllStatementsWithCategory()
    {
        $query = "SELECT s.*, c.name AS category_name
                  FROM stemwijzer_statements s
                  JOIN stemwijzer_categories c ON c.id = s.category_id
                  ORDER BY s.sort_order, s.id";
        $result = $this->DB->read($query);
        return $result;
    }

    public function getActiveStatementsWithCategory()
    {
        $query = "SELECT s.id, s.text, s.sort_order, c.name AS category_name
                  FROM stemwijzer_statements s
                  JOIN stemwijzer_categories c ON c.id = s.category_id
                  WHERE s.is_active = 1
                  ORDER BY s.sort_order, s.id";
        $result = $this->DB->read($query);
        return $result;
    }

    public function findActiveByIds(array $ids): array
    {
        if (empty($ids)) {
            return [];
        }

        $placeholders = [];
        $params = [];
        foreach (array_values($ids) as $i => $id) {
            $placeholders[] = ":id$i";
            $params["id$i"] = (int)$id;
        }

        $query = "SELECT id, axis_id, axis_dir, weight
              FROM stemwijzer_statements
              WHERE is_active = 1 AND id IN (" . implode(',', $placeholders) . ")";

        $rows = $this->DB->read($query, $params) ?: [];

        $result = [];
        foreach ($rows as $row) {
            $result[(int)$row['id']] = [
                'axis_id'  => (int)$row['axis_id'],
                'axis_dir' => (int)$row['axis_dir'],
                'weight'   => (float)$row['weight'],
            ];
        }
        return $result;
    }
}
