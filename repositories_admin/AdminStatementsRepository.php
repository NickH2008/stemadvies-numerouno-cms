<?php

namespace repositories_admin;

use controllers_admin\AdminDatabaseController;

class AdminStatementsRepository
{
    private AdminDatabaseController $database;

    public function __construct()
    {
        $this->database = new AdminDatabaseController();
    }

    public function getById(int $id): ?array
    {
        $statements = $this->database->read(
            'SELECT s.id, s.category_id, s.axis_id, s.axis_dir,
                    s.weight, s.text, s.is_active, s.sort_order,
                    c.name AS category_name
             FROM stemwijzer_statements s
             JOIN stemwijzer_categories c ON c.id = s.category_id
             WHERE s.id = :id',
            ['id' => $id]
        );

        return $statements[0] ?? null;
    }

    public function getCategories(): array
    {
        return $this->database->read(
            'SELECT id, name FROM stemwijzer_categories ORDER BY name'
        );
    }

    public function getAxes(): array
    {
        return $this->database->read(
            'SELECT id, name, label_min, label_max FROM stemwijzer_axes ORDER BY id'
        );
    }

    public function categoryExists(int $id): bool
    {
        return $this->database->read(
                'SELECT id FROM stemwijzer_categories WHERE id = :id',
                ['id' => $id]
            ) !== [];
    }

    public function axisExists(int $id): bool
    {
        return $this->database->read(
                'SELECT id FROM stemwijzer_axes WHERE id = :id',
                ['id' => $id]
            ) !== [];
    }

    public function create(array $statement): string|false
    {
        $saved = $this->database->save(
            'INSERT INTO stemwijzer_statements
                (category_id, axis_id, axis_dir, weight, text, is_active, sort_order)
             SELECT :category_id, :axis_id, :axis_dir, :weight, :text, :is_active,
                    COALESCE(MAX(sort_order), 0) + 1
             FROM stemwijzer_statements',
            $statement
        );

        return $saved ? $this->database->lastInsertId() : false;
    }

    public function update(int $id, array $statement): bool
    {
        if ($this->getById($id) === null) {
            return false;
        }

        $statement['id'] = $id;

        return $this->database->save(
            'UPDATE stemwijzer_statements
             SET category_id = :category_id,
                 axis_id = :axis_id,
                 axis_dir = :axis_dir,
                 weight = :weight,
                 text = :text,
                 is_active = :is_active
             WHERE id = :id',
            $statement
        );
    }

    public function delete(int $id): bool
    {
        if ($this->getById($id) === null) {
            return false;
        }

        return $this->database->save(
            'DELETE FROM stemwijzer_statements WHERE id = :id',
            ['id' => $id]
        );
    }
}
