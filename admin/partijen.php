<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Partijen | Stemadvies</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/parties/css/main.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/admin/css/partijen.css">
</head>

<body class="parties-view">
    <?php require __DIR__ . '/../component_admin/sidebar.php'; ?>

    <main class="parties-page">
        <header class="page-heading">
            <div>
                <h1>Partijen</h1>
                <p>Beheer de deelnemende politieke partijen</p>
            </div>
            <button class="button button-primary" type="button" id="add-party">
                <span aria-hidden="true">+</span> Toevoegen
            </button>
        </header>

        <section aria-label="Partijen">
            <div class="toolbar">
                <label class="search-box">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-4-4" />
                    </svg>
                    <input class="search-input" id="party-search" type="search" placeholder="Zoek een partij..." autocomplete="off" aria-label="Zoek een partij">
                </label>
                <span class="party-count" id="party-count" aria-live="polite"></span>
            </div>

            <div class="party-grid" id="party-grid">
                <?php foreach (($parties ?? []) as $party): ?>
                    <?php
                    $name = (string) ($party['name'] ?? '');
                    $shortName = (string) ($party['short_name'] ?? $name);
                    $website = trim((string) ($party['website'] ?? ''));
                    $websiteLabel = preg_replace('/^https?:\/\//i', '', $website);
                    $websiteHref = $website === '' ? '' : (preg_match('/^https?:\/\//i', $website) ? $website : 'https://' . $website);
                    $logoPath = trim((string) ($party['logo_path'] ?? ''));
                    $logoUrl = $logoPath === '' ? '' : BASE_PATH . '/admin/' . preg_replace('#^(?:\./)+#', '', $logoPath);
                    ?>
                    <article class="party-card" data-party-id="<?= (int) ($party['id'] ?? 0) ?>" data-name="<?= htmlspecialchars(strtolower($name), ENT_QUOTES, 'UTF-8') ?>" data-website="<?= htmlspecialchars($websiteLabel, ENT_QUOTES, 'UTF-8') ?>" data-short-name="<?= htmlspecialchars($shortName, ENT_QUOTES, 'UTF-8') ?>" data-logo-path="<?= htmlspecialchars($logoPath, ENT_QUOTES, 'UTF-8') ?>" data-is-active="<?= (int) ($party['is_active'] ?? 1) ?>" data-sort-order="<?= (int) ($party['sort_order'] ?? 0) ?>">
                        <div class="party-logo">
                            <?php if ($logoUrl !== ''): ?>
                                <img src="<?= htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8') ?>" alt="">
                            <?php else: ?>
                                <?= htmlspecialchars($shortName, ENT_QUOTES, 'UTF-8') ?>
                            <?php endif; ?>
                        </div>
                        <div class="party-info">
                            <h2 class="party-name"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></h2>
                            <?php if ($websiteHref !== ''): ?>
                                <a class="party-website" href="<?= htmlspecialchars($websiteHref, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($websiteLabel, ENT_QUOTES, 'UTF-8') ?></a>
                            <?php else: ?>
                                <span class="party-website">Geen website</span>
                            <?php endif; ?>
                        </div>
                        <div class="party-actions">
                            <button class="action-button action-edit" type="button" data-edit>Bewerk</button>
                            <button class="action-button action-delete" type="button" data-delete>Wis</button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="empty-state" id="empty-state">Geen partijen gevonden.</p>
        </section>
    </main>

    <dialog id="party-dialog" aria-labelledby="dialog-title">
        <form class="dialog-content" id="party-form">
            <div class="dialog-heading">
                <div>
                    <h2 id="dialog-title">Partij toevoegen</h2>
                    <p id="dialog-description">Voeg een partij toe aan de beheeromgeving.</p>
                </div>
                <button class="close-dialog" type="button" aria-label="Sluiten" data-close>&times;</button>
            </div>
            <div class="form-fields">
                <label class="field">Naam<input name="name" required maxlength="100" placeholder="Bijv. Nieuwe Partij"></label>
                <div class="field-row">
                    <label class="field">Afkorting<input name="short" required maxlength="20" placeholder="Bijv. NP"></label>
                    <label class="field">Website<input name="website" type="text" maxlength="255" placeholder="www.partij.nl"></label>
                </div>
                <label class="field logo-upload">
                    Logo uploaden
                    <span class="ph-file logo">
                        <input name="logo" type="file" accept="image/png,image/jpeg,image/webp,image/gif">
                        <span>Kies afbeelding</span>
                    </span>
                    <small>PNG, JPG, WEBP of GIF · maximaal 2 MB. Laat leeg om het huidige logo te behouden.</small>
                    <span class="logo-preview" id="logo-preview" aria-live="polite"></span>
                </label>
                <label class="active-field">
                    <input name="is_active" type="checkbox" checked>
                    <span><strong>Is actief</strong><small>Deze partij is zichtbaar in de beheeromgeving.</small></span>
                </label>
            </div>
            <div class="dialog-actions">
                <button class="button button-secondary" type="button" data-close>Annuleren</button>
                <button class="button button-primary" id="save-party" type="submit">Partij aanmaken</button>
            </div>
        </form>
    </dialog>

    <script>const BASE_PATH = <?= json_encode(BASE_PATH) ?>;</script>
    <script src="<?= BASE_PATH ?>/admin/js/Partijen.js"></script>
</body>

</html>