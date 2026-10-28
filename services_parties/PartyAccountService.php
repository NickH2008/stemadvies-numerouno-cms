<?php

namespace services_parties;

use repositories_parties\PartyAccountRepository;

class PartyAccountService
{
    // Logos are stored next to the admin assets so the admin pages resolve them the same way
    private const LOGO_DIR = __DIR__ . '/../admin/assets/partijen/';
    private const LOGO_MAX_BYTES = 2 * 1024 * 1024;
    private const LOGO_TYPES = [
        'image/png' => 'png',
        'image/jpeg' => 'jpg',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    private PartyAccountRepository $accountRepository;

    public function __construct()
    {
        $this->accountRepository = new PartyAccountRepository();
    }

    public function getParty(int $partyId): ?array
    {
        return $this->accountRepository->getParty($partyId);
    }

    public function getUser(int $userId): ?array
    {
        $user = $this->accountRepository->getUser($userId);
        if ($user !== null) {
            unset($user['password_hash']);
        }
        return $user;
    }

    // Turns a stored logo_path ("./assets/partijen/x.png") into a public URL
    public function logoUrl(?string $logoPath): string
    {
        $logoPath = trim((string) $logoPath);
        if ($logoPath === '') {
            return '';
        }
        if (preg_match('#^(?:https?:)?//#i', $logoPath) || str_starts_with($logoPath, '/')) {
            return $logoPath;
        }
        return BASE_PATH . '/admin/' . preg_replace('#^(?:\./)+#', '', $logoPath);
    }

    // Returns an error message, or null on success
    public function updateParty(int $partyId, array $input): ?string
    {
        $name = trim((string) ($input['name'] ?? ''));
        $shortName = trim((string) ($input['short_name'] ?? ''));
        $website = trim((string) ($input['website'] ?? ''));

        if ($name === '' || mb_strlen($name, 'UTF-8') > 100) {
            return 'Vul een partijnaam in van maximaal 100 tekens.';
        }
        if ($shortName === '' || mb_strlen($shortName, 'UTF-8') > 20) {
            return 'Vul een afkorting in van maximaal 20 tekens.';
        }
        if ($website !== '') {
            if (!preg_match('#^https?://#i', $website)) {
                $website = 'https://' . $website;
            }
            if (mb_strlen($website, 'UTF-8') > 255 || filter_var($website, FILTER_VALIDATE_URL) === false) {
                return 'Vul een geldige website in.';
            }
        }

        $saved = $this->accountRepository->updateParty($partyId, [
            'name' => $name,
            'short_name' => $shortName,
            'website' => $website === '' ? null : $website,
        ]);

        return $saved ? null : 'Opslaan is niet gelukt, probeer het opnieuw.';
    }

    public function updateLogo(int $partyId, ?array $file): ?string
    {
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return 'Kies eerst een afbeelding.';
        }
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE || $file['size'] > self::LOGO_MAX_BYTES) {
            return 'Het logo mag maximaal 2 MB groot zijn.';
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            return 'Uploaden is niet gelukt, probeer het opnieuw.';
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $extension = self::LOGO_TYPES[$mime] ?? null;
        if ($extension === null || getimagesize($file['tmp_name']) === false) {
            return 'Upload een PNG, JPG, WEBP of GIF afbeelding.';
        }

        if (!is_dir(self::LOGO_DIR) && !mkdir(self::LOGO_DIR, 0775, true)) {
            return 'Uploaden is niet gelukt, probeer het opnieuw.';
        }

        $fileName = 'party-' . $partyId . '-' . bin2hex(random_bytes(6)) . '.' . $extension;
        if (!move_uploaded_file($file['tmp_name'], self::LOGO_DIR . $fileName)) {
            return 'Uploaden is niet gelukt, probeer het opnieuw.';
        }

        $previous = $this->accountRepository->getParty($partyId)['logo_path'] ?? '';

        if (!$this->accountRepository->updateLogo($partyId, './assets/partijen/' . $fileName)) {
            @unlink(self::LOGO_DIR . $fileName);
            return 'Opslaan is niet gelukt, probeer het opnieuw.';
        }

        // Only clean up logos this page uploaded itself, never ones set by the admin
        $previousFile = basename((string) $previous);
        if (preg_match('/^party-' . $partyId . '-[0-9a-f]+\.\w+$/', $previousFile)) {
            @unlink(self::LOGO_DIR . $previousFile);
        }

        return null;
    }

    public function updateUsername(int $userId, string $username): ?string
    {
        $username = trim($username);

        if (!preg_match('/^[A-Za-z0-9._-]{3,50}$/', $username)) {
            return 'Een gebruikersnaam heeft 3 tot 50 tekens: letters, cijfers, punt, streepje of underscore.';
        }
        if ($this->accountRepository->usernameTaken($username, $userId)) {
            return 'Deze gebruikersnaam is al in gebruik.';
        }

        return $this->accountRepository->updateUsername($userId, $username)
            ? null
            : 'Opslaan is niet gelukt, probeer het opnieuw.';
    }

    public function updatePassword(int $userId, string $current, string $new, string $confirm): ?string
    {
        $user = $this->accountRepository->getUser($userId);

        if ($user === null || !password_verify($current, $user['password_hash'])) {
            return 'Je huidige wachtwoord klopt niet.';
        }
        if (mb_strlen($new, 'UTF-8') < 8) {
            return 'Je nieuwe wachtwoord moet minimaal 8 tekens hebben.';
        }
        if ($new !== $confirm) {
            return 'De nieuwe wachtwoorden komen niet overeen.';
        }

        return $this->accountRepository->updatePassword($userId, password_hash($new, PASSWORD_DEFAULT))
            ? null
            : 'Opslaan is niet gelukt, probeer het opnieuw.';
    }
}
