<?php

namespace repositories_admin;

use controllers_admin\AdminDatabaseController;

class AdminPartiesRepository
{
    private AdminDatabaseController $database;

    public function __construct()
    {
        $this->database = new AdminDatabaseController();
    }

    public function getAll(): array
    {
        return $this->database->read(
            'SELECT id, name, short_name, website, logo_path, is_active, sort_order FROM stemwijzer_parties ORDER BY sort_order, name'
        );
    }

    public function getById(int $id): ?array
    {
        $parties = $this->database->read(
            'SELECT id, name, short_name, website, logo_path, is_active, sort_order FROM stemwijzer_parties WHERE id = :id',
            ['id' => $id]
        );

        return $parties[0] ?? null;
    }

    public function create(array $party): string|false
    {
        $saved = $this->database->save(
            'INSERT INTO stemwijzer_parties (name, short_name, website, logo_path, is_active, sort_order) VALUES (:name, :short_name, :website, :logo_path, :is_active, :sort_order)',
            $party
        );

        return $saved ? $this->database->lastInsertId() : false;
    }

    public function update(int $id, array $party): bool
    {
        $saved = $this->database->save(
            'UPDATE stemwijzer_parties SET name = :name, short_name = :short_name, website = :website, logo_path = :logo_path, is_active = :is_active, sort_order = :sort_order WHERE id = :id',
            [...$party, 'id' => $id]
        );

        if ($saved) {
            return true;
        }

        $current = $this->getById($id);
        if ($current === null) {
            return false;
        }

        foreach ($party as $field => $value) {
            if ((string) ($current[$field] ?? '') !== (string) ($value ?? '')) {
                return false;
            }
        }

        return true;
    }

    public function delete(int $id): bool
    {
        return $this->database->save('DELETE FROM stemwijzer_parties WHERE id = :id', ['id' => $id]);
    }
}
