<?php

namespace services_admin;

use repositories_admin\AdminPartiesRepository;

class AdminPartiesService
{
    private const LOGO_DIR = __DIR__ . '/../admin/assets/partijen/';
    private const LOGO_MAX_BYTES = 2 * 1024 * 1024;
    private const LOGO_TYPES = [
        'image/png' => 'png',
        'image/jpeg' => 'jpg',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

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

    /**
     * @return array{path: ?string, error: ?string}
     */
    public function storeLogoUpload(?array $file): array
    {
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ['path' => null, 'error' => null];
        }

        if (
            ($file['error'] ?? null) === UPLOAD_ERR_INI_SIZE ||
            ($file['error'] ?? null) === UPLOAD_ERR_FORM_SIZE ||
            (int) ($file['size'] ?? 0) > self::LOGO_MAX_BYTES
        ) {
            return ['path' => null, 'error' => 'Het logo mag maximaal 2 MB groot zijn.'];
        }

        $temporaryPath = $file['tmp_name'] ?? '';
        if (
            ($file['error'] ?? null) !== UPLOAD_ERR_OK ||
            !is_string($temporaryPath) ||
            !is_uploaded_file($temporaryPath)
        ) {
            return ['path' => null, 'error' => 'Logo uploaden is niet gelukt. Probeer het opnieuw.'];
        }

        $mimeType = (new \finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
        $extension = self::LOGO_TYPES[$mimeType] ?? null;
        if ($extension === null || getimagesize($temporaryPath) === false) {
            return ['path' => null, 'error' => 'Upload een PNG-, JPG-, WEBP- of GIF-afbeelding.'];
        }

        if (!is_dir(self::LOGO_DIR) && !mkdir(self::LOGO_DIR, 0775, true)) {
            return ['path' => null, 'error' => 'De map voor partijlogo’s kon niet worden aangemaakt.'];
        }

        $fileName = 'admin-party-' . bin2hex(random_bytes(8)) . '.' . $extension;
        if (!move_uploaded_file($temporaryPath, self::LOGO_DIR . $fileName)) {
            return ['path' => null, 'error' => 'Logo opslaan is niet gelukt. Probeer het opnieuw.'];
        }

        return ['path' => './assets/partijen/' . $fileName, 'error' => null];
    }

    public function removeUploadedLogo(?string $logoPath): void
    {
        if ($logoPath === null || !str_starts_with($logoPath, './assets/partijen/')) {
            return;
        }

        $fileName = basename((string) $logoPath);
        if (!preg_match('/^(?:admin-party-[0-9a-f]{16}|party-[1-9][0-9]*-[0-9a-f]{12})\.(?:png|jpg|webp|gif)$/', $fileName)) {
            return;
        }

        $filePath = self::LOGO_DIR . $fileName;
        if (is_file($filePath) && !unlink($filePath)) {
            error_log('Unable to remove uploaded party logo: ' . $filePath);
        }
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
