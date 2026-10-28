<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Standpunten | Stemadvies</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/parties/css/main.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/admin/css/standpunten.css">
</head>
<body>
<?php include __DIR__ . '/../component_admin/sidebar.php'; ?>

<main class="parties-page">
    <header class="page-heading">
        <div>
            <h1>Standpunten</h1>
            <p>Bekijk per partij het gekozen standpunt bij elke stelling</p>
        </div>
    </header>

    <div class="toolbar">
        <label class="party-picker">
            <span>Partij</span>
            <select id="party-select" <?= empty($parties) ? 'disabled' : '' ?>>
                <?php foreach (($parties ?? []) as $party): ?>
                    <option value="<?= (int) $party['id'] ?>">
                        <?= htmlspecialchars($party['name'] . ' (' . $party['short_name'] . ')' . (empty($party['is_active']) ? ' – inactief' : ''), ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <span class="position-summary" id="position-summary"></span>
    </div>

    <?php if (!empty($parties)): ?>
        <div class="position-list" id="position-list">
            <?php foreach (($statements ?? []) as $index => $statement): ?>
                <?php $statementId = (int) $statement['id']; ?>
                <article class="position-card" data-statement-id="<?= $statementId ?>">
                    <span class="statement-number"><?= $index + 1 ?></span>
                    <div class="statement-info">
                        <span class="statement-category"><?= htmlspecialchars((string) ($statement['category_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                        <p class="statement-text"><?= htmlspecialchars((string) ($statement['text'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                        <?php if (empty($statement['is_active'])): ?>
                            <span class="statement-inactive">Inactief</span>
                        <?php endif; ?>
                    </div>
                    <div class="position-options" role="radiogroup" aria-label="Standpunt bij stelling <?= $index + 1 ?>" aria-disabled="true">
                        <label class="position-option option-agree">
                            <input type="radio" name="position-<?= $statementId ?>" value="1"><span>Eens</span>
                        </label>
                        <label class="position-option option-neutral">
                            <input type="radio" name="position-<?= $statementId ?>" value="0"><span>Neutraal</span>
                        </label>
                        <label class="position-option option-disagree">
                            <input type="radio" name="position-<?= $statementId ?>" value="-1"><span>Oneens</span>
                        </label>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (empty($parties) || empty($statements)): ?>
        <p class="empty-state"><?= empty($parties) ? 'Voeg eerst een partij toe.' : 'Voeg eerst een stelling toe.' ?></p>
    <?php endif; ?>
</main>

<dialog class="readonly-dialog" id="readonly-dialog" aria-labelledby="readonly-dialog-title" aria-describedby="readonly-dialog-description">
    <div class="readonly-dialog-content">
        <div class="readonly-dialog-icon" aria-hidden="true">!</div>
        <div class="readonly-dialog-copy">
            <h2 id="readonly-dialog-title">Standpunt alleen bekijken</h2>
            <p id="readonly-dialog-description">De superadmin kan de gekozen standpunten van een partij bekijken, maar niet aanpassen.</p>
        </div>
        <button class="readonly-dialog-close" type="button" aria-label="Melding sluiten" data-close-readonly-dialog>&times;</button>
        <button class="readonly-dialog-button" type="button" data-close-readonly-dialog>Begrepen</button>
    </div>
</dialog>

<script id="positions-data" type="application/json"><?= json_encode((object) ($positions ?? []), JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<script>const BASE_PATH = <?= json_encode(BASE_PATH) ?>;</script>
<script src="<?= BASE_PATH ?>/admin/js/standpunten.js"></script>
</body>
</html>
