<?php

namespace services_admin;

use repositories_admin\AdminStatementsRepository;

class AdminStatementsService
{
    private AdminStatementsRepository $statementsRepository;

    public function __construct()
    {
        $this->statementsRepository = new AdminStatementsRepository();
    }

    public function getStatement(int $id): ?array
    {
        return $this->statementsRepository->getById($id);
    }

    public function getCategories(): array
    {
        return $this->statementsRepository->getCategories();
    }

    public function getAxes(): array
    {
        return $this->statementsRepository->getAxes();
    }

    public function normalizeStatement(array $input): ?array
    {
        $textInput = $input['text'] ?? null;
        if (!is_string($textInput)) {
            return null;
        }

        $text = trim($textInput);
        if ($text === '' || mb_strlen($text, 'UTF-8') > 500) {
            return null;
        }

        $categoryId = filter_var($input['category_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $axisId = filter_var($input['axis_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $axisDir = filter_var($input['axis_dir'] ?? null, FILTER_VALIDATE_INT);
        $weight = filter_var($input['weight'] ?? 1, FILTER_VALIDATE_FLOAT);

        if (
            $categoryId === false ||
            $axisId === false ||
            !in_array($axisDir, [-1, 1], true) ||
            $weight === false ||
            $weight <= 0 ||
            $weight > 99.9
        ) {
            return null;
        }

        $isActive = $input['is_active'] ?? 1;
        if (!in_array($isActive, [0, 1, '0', '1', false, true], true)) {
            return null;
        }

        return [
            'category_id' => $categoryId,
            'axis_id' => $axisId,
            'axis_dir' => $axisDir,
            'weight' => round($weight, 1),
            'text' => $text,
            'is_active' => (int)$isActive,
        ];
    }

    public function createStatement(array $input): string|false
    {
        $statement = $this->normalizeStatement($input);
        if (
            $statement === null ||
            !$this->statementsRepository->categoryExists($statement['category_id']) ||
            !$this->statementsRepository->axisExists($statement['axis_id'])
        ) {
            return false;
        }

        return $this->statementsRepository->create($statement);
    }


    public function updateStatement(int $id, array $input): bool
    {
        $statement = $this->normalizeStatement($input);

        if (
            $statement === null ||
            $this->statementsRepository->getById($id) === null ||
            !$this->statementsRepository->categoryExists($statement['category_id']) ||
            !$this->statementsRepository->axisExists($statement['axis_id'])
        ) {
            return false;
        }

        return $this->statementsRepository->update($id, $statement);
    }

    public function deleteStatement(int $id): bool
    {
        if ($this->statementsRepository->getById($id) === null) {
            return false;
        }

        return $this->statementsRepository->delete($id);
    }

}
