<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toegangsbeheer | Stemadvies</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/parties/css/main.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/admin/css/toegang.css">
</head>
<body class="access-view">
    <?php include __DIR__ . '/../component_admin/sidebar.php'; ?>

    <main class="access-page">
        <header class="access-heading">
            <div>
                <h1>Toegangsbeheer</h1>
                <p>Inloggegevens voor het partijportaal</p>
            </div>
            <button class="access-add-button" type="button" id="open-create-party">
                <span aria-hidden="true">+</span> Partij aanmaken
            </button>
        </header>

        <aside class="access-notice" aria-label="Veiligheidsinformatie">
            <span class="notice-icon" aria-hidden="true">!</span>
            <p><strong>Veilig beheer</strong><span>Wachtwoorden zijn versleuteld opgeslagen en kunnen hier niet worden ingezien.</span></p>
        </aside>

        <section class="access-grid" id="access-grid" aria-label="Partijaccounts">
            <?php foreach (($accounts ?? []) as $account): ?>
                <?php
                $partyId = (int) ($account['party_id'] ?? 0);
                $partyName = (string) ($account['name'] ?? '');
                $shortName = (string) ($account['short_name'] ?? $partyName);
                $logoPath = trim((string) ($account['logo_path'] ?? ''));
                $logoUrl = $logoPath === '' ? '' : BASE_PATH . '/admin/' . preg_replace('#^(?:\./)+#', '', $logoPath);
                $hasAccount = !empty($account['account_id']);
                $isActive = $hasAccount && (int) ($account['account_is_active'] ?? 0) === 1;
                $status = !$hasAccount ? 'Nog niet ingesteld' : ($isActive ? 'Actief' : 'Geblokkeerd');
                $statusClass = !$hasAccount ? 'is-pending' : ($isActive ? 'is-active' : 'is-disabled');
                ?>
                <article class="access-card" data-party-id="<?= $partyId ?>" data-party-name="<?= htmlspecialchars($partyName, ENT_QUOTES, 'UTF-8') ?>" data-short-name="<?= htmlspecialchars($shortName, ENT_QUOTES, 'UTF-8') ?>" data-account-id="<?= $hasAccount ? (int) $account['account_id'] : '' ?>" data-username="<?= htmlspecialchars((string) ($account['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" data-is-active="<?= $isActive ? '1' : '0' ?>">
                    <header class="access-card-heading">
                        <span class="access-party-logo">
                            <?php if ($logoUrl !== ''): ?>
                                <img src="<?= htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8') ?>" alt="">
                            <?php else: ?>
                                <?= htmlspecialchars($shortName, ENT_QUOTES, 'UTF-8') ?>
                            <?php endif; ?>
                        </span>
                        <span class="access-party-copy">
                            <strong><?= htmlspecialchars($partyName, ENT_QUOTES, 'UTF-8') ?></strong>
                            <span>Partijportaal</span>
                        </span>
                        <span class="account-status <?= $statusClass ?>"><span aria-hidden="true"></span><?= $status ?></span>
                    </header>

                    <div class="access-details">
                        <div class="access-detail">
                            <span class="access-label">Gebruikersnaam</span>
                            <span class="access-value username-value"><?= $hasAccount ? htmlspecialchars((string) $account['username'], ENT_QUOTES, 'UTF-8') : 'Nog niet ingesteld' ?></span>
                        </div>
                        <div class="access-detail">
                            <span class="access-label">Wachtwoord</span>
                            <span class="access-value password-value"><?= $hasAccount ? '••••••••••••' : 'Nog niet ingesteld' ?></span>
                        </div>
                    </div>

                    <footer class="access-card-footer">
                        <button class="access-reset-button" type="button" data-edit-access>
                            <?= $hasAccount ? 'Nieuw wachtwoord instellen' : 'Toegang instellen' ?>
                        </button>
                    </footer>
                </article>
            <?php endforeach; ?>
        </section>

        <p class="access-empty" id="access-empty" hidden>Er zijn nog geen partijen aangemaakt.</p>
        <p class="access-feedback" id="access-feedback" role="status" aria-live="polite"></p>
    </main>

    <dialog class="access-dialog" id="access-dialog" aria-labelledby="access-dialog-title">
        <form class="access-dialog-content" id="access-form">
            <header class="access-dialog-heading">
                <div>
                    <h2 id="access-dialog-title">Inloggegevens instellen</h2>
                    <p id="access-dialog-description">Stel de toegang voor dit partijportaal in.</p>
                </div>
                <button class="dialog-close" type="button" data-close-dialog aria-label="Sluiten">&times;</button>
            </header>

            <label class="access-field" for="access-username">Gebruikersnaam</label>
            <input class="access-input" id="access-username" name="username" maxlength="50" autocomplete="username" required>

            <label class="access-field" for="access-password">Nieuw wachtwoord</label>
            <div class="password-control">
                <input class="access-input" id="access-password" name="password" type="password" minlength="8" maxlength="255" autocomplete="new-password" required>
                <button class="password-generate" type="button" id="generate-password">Genereren</button>
            </div>
            <p class="password-hint">Gebruik minimaal 8 tekens. Het wachtwoord wordt na opslaan niet opnieuw getoond.</p>

            <label class="access-toggle">
                <input type="checkbox" name="is_active" checked>
                <span><strong>Portaaltoegang actief</strong><small>De partij kan inloggen op het portaal.</small></span>
            </label>

            <p class="access-form-error" id="access-form-error" role="alert" hidden></p>
            <footer class="access-dialog-actions">
                <button class="dialog-cancel" type="button" data-close-dialog>Annuleren</button>
                <button class="dialog-save" type="submit" id="save-access">Opslaan</button>
            </footer>
        </form>
    </dialog>

    <dialog class="access-dialog party-create-dialog" id="create-party-dialog" aria-labelledby="create-party-title">
        <form class="access-dialog-content" id="create-party-form">
            <header class="access-dialog-heading">
                <div>
                    <h2 id="create-party-title">Partij toevoegen</h2>
                    <p>Voeg een partij toe aan de beheeromgeving.</p>
                </div>
                <button class="dialog-close" type="button" data-close-party-dialog aria-label="Sluiten">&times;</button>
            </header>

            <label class="access-field" for="new-party-name">Naam</label>
            <input class="access-input" id="new-party-name" name="name" maxlength="100" placeholder="Bijv. Nieuwe Partij" required>

            <div class="party-create-row">
                <div>
                    <label class="access-field" for="new-party-short-name">Afkorting</label>
                    <input class="access-input" id="new-party-short-name" name="short_name" maxlength="20" placeholder="Bijv. NP" required>
                </div>
                <div>
                    <label class="access-field" for="new-party-website">Website</label>
                    <input class="access-input" id="new-party-website" name="website" maxlength="255" placeholder="https://">
                </div>
            </div>

            <label class="access-field" for="new-party-logo">Logo-pad</label>
            <input class="access-input" id="new-party-logo" name="logo_path" maxlength="255" placeholder="./assets/partijen/logo.png">

            <label class="access-toggle party-active-toggle">
                <input type="checkbox" name="is_active" checked>
                <span><strong>Partij actief</strong><small>Deze partij is zichtbaar in de beheeromgeving.</small></span>
            </label>

            <p class="access-form-error" id="create-party-error" role="alert" hidden></p>
            <footer class="access-dialog-actions">
                <button class="dialog-cancel" type="button" data-close-party-dialog>Annuleren</button>
                <button class="dialog-save" type="submit" id="create-party-save">Partij aanmaken</button>
            </footer>
        </form>
    </dialog>

    <script>const BASE_PATH = <?= json_encode(BASE_PATH) ?>;</script>
    <script src="<?= BASE_PATH ?>/admin/js/toegang.js"></script>
</body>
</html>