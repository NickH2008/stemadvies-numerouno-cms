<?php

namespace services_admin;

use repositories_admin\AdminPartiesRepository;

class AdminPartiesService
{
    private AdminPartiesRepository $partiesRepository;

    public function __construct()
    {
        $this->partiesRepository = new AdminPartiesRepository();
    }

    public function getAllParties(): array
    {
        return $this->partiesRepository->getAll();
    }

    public function getParty(int $id): ?array
    {
        return $this->partiesRepository->getById($id);
    }

    public function normalizeParty(array $input): ?array
    {
        $nameInput = $input['name'] ?? null;
        $shortNameInput = $input['short_name'] ?? null;
        $websiteInput = $input['website'] ?? null;
        $logoPathInput = $input['logo_path'] ?? null;

        if (
            !is_string($nameInput) ||
            !is_string($shortNameInput) ||
            ($websiteInput !== null && !is_string($websiteInput)) ||
            ($logoPathInput !== null && !is_string($logoPathInput))
        ) {
            return null;
        }

        $name = trim($nameInput);
        $shortName = trim($shortNameInput);
        $website = trim($websiteInput ?? '');
        $logoPath = trim($logoPathInput ?? '');

        if (
            $name === '' ||
            $shortName === '' ||
            mb_strlen($name, 'UTF-8') > 100 ||
            mb_strlen($shortName, 'UTF-8') > 20 ||
            mb_strlen($website, 'UTF-8') > 255 ||
            mb_strlen($logoPath, 'UTF-8') > 255
        ) {
            return null;
        }

        $isActive = $input['is_active'] ?? 1;
        if (!in_array($isActive, [0, 1, '0', '1', false, true], true)) {
            return null;
        }

        $sortOrder = filter_var($input['sort_order'] ?? 0, FILTER_VALIDATE_INT);
        if ($sortOrder === false) {
            return null;
        }

        return [
            'name' => $name,
            'short_name' => $shortName,
            'website' => $website === '' ? null : $website,
            'logo_path' => $logoPath === '' ? null : $logoPath,
            'is_active' => (int) $isActive,
            'sort_order' => $sortOrder,
        ];
    }

    public function createParty(array $input): string|false
    {
        $party = $this->normalizeParty($input);
        if ($party === null) {
            return false;
        }

        return $this->partiesRepository->create($party);
    }

    public function updateParty(int $id, array $input): bool
    {
        $party = $this->normalizeParty($input);
        if ($id < 1 || $party === null) {
            return false;
        }

        return $this->partiesRepository->update($id, $party);
    }

    public function deleteParty(int $id): bool
    {
        return $id > 0 && $this->partiesRepository->delete($id);
    }
}
