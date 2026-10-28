<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Stellingen</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/parties/css/main.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/admin/css/stellingen.css">
</head>
<body>
<?php include __DIR__ . '/../component_admin/sidebar.php'; ?>

<main class="parties-page">
    <header class="page-heading">
        <div>
            <h1>Stellingen</h1>
            <p>Beheer de politieke stellingen</p>
        </div>
        <button class="add-party-button" type="button" id="add-statement">
            <span aria-hidden="true">+</span> Toevoegen
        </button>
    </header>

    <section aria-label="Stellingen">
        <div class="toolbar">
            <label class="search-box">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-4-4"/>
                </svg>
                <input class="search-input" id="statement-search" type="search" placeholder="Zoek een stelling..."
                       autocomplete="off" aria-label="Zoek een stelling">
            </label>
            <span class="statement-count" id="statement-count"><?= count($statements ?? []) ?> stellingen</span>
        </div>

        <div class="statement-list" id="statement-list">

            <?php foreach (($statements ?? []) as $index => $statement): ?>
                <article class="statement-card" data-statement-id="<?= (int)($statement['id'] ?? 0) ?>">
                    <span class="statement-number"><?= $index + 1 ?></span>

                    <div class="statement-info">
            <span class="statement-category">
                <?= htmlspecialchars(
                    (string)($statement['category_name'] ?? ''),
                    ENT_QUOTES,
                    'UTF-8') ?>
            </span>

                        <p class="statement-text">
                            <?= htmlspecialchars(
                                (string)($statement['text'] ?? ''),
                                ENT_QUOTES,
                                'UTF-8') ?>
                        </p>
                    </div>

                    <?php if (empty($statement['is_active'])): ?>
                        <span class="statement-inactive">Inactief</span>
                    <?php endif; ?>

                    <div class="statement-actions">
                        <button type="button" class="statement-edit" data-action="edit"
                                data-id="<?= (int)($statement['id'] ?? 0) ?>">
                            Bewerken
                        </button>

                        <button type="button" class="statement-delete" data-action="delete"
                                data-id="<?= (int)($statement['id'] ?? 0) ?>">
                            Verwijderen
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>

        </div>

        <p class="empty-state" id="empty-state" <?= empty($statements) ? '' : 'hidden' ?>>Geen stellingen gevonden.</p>
    </section>
</main>

<dialog id="statement-dialog" aria-labelledby="dialog-title">
    <form class="dialog-content" id="statement-form">
        <div class="dialog-heading">
            <div>
                <h2 id="dialog-title">Stelling toevoegen</h2>
                <p>Voeg een nieuwe stelling toe aan het stemadvies.</p>
            </div>
            <button class="close-dialog" type="button" aria-label="Sluiten" data-close>&times;</button>
        </div>
        <div class="form-fields">
            <label class="field">Stelling
                <textarea name="text" required maxlength="500" rows="3"
                          placeholder="Bijv. Er moeten meer sociale huurwoningen komen."></textarea>
            </label>
            <div class="field-row">
                <label class="field">Categorie
                    <select name="category_id" required>
                        <option value="" disabled selected>Kies een categorie</option>
                        <?php foreach (($categories ?? []) as $category): ?>
                            <option value="<?= (int)$category['id'] ?>"><?= htmlspecialchars((string)$category['name'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="field">As
                    <select name="axis_id" id="axis-select" required>
                        <option value="" disabled selected>Kies een as</option>
                        <?php foreach (($axes ?? []) as $axis): ?>
                            <option value="<?= (int)$axis['id'] ?>"
                                    data-label-min="<?= htmlspecialchars((string)$axis['label_min'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-label-max="<?= htmlspecialchars((string)$axis['label_max'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($axis['label_min'] . ' – ' . $axis['label_max'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <div class="field-row">
                <label class="field">"Eens" schuift richting
                    <select name="axis_dir" id="direction-select" required>
                        <option value="1">Maximum van de as</option>
                        <option value="-1">Minimum van de as</option>
                    </select>
                </label>
                <label class="field">Weging
                    <input name="weight" type="number" required min="0.1" max="99.9" step="0.1" value="1.0">
                </label>
            </div>
            <label class="active-field">
                <input name="is_active" type="checkbox" checked>
                <span><strong>Is actief</strong><small>Deze stelling wordt getoond in het stemadvies.</small></span>
            </label>
        </div>
        <div class="dialog-actions">
            <button class="button button-secondary" type="button" data-close>Annuleren</button>
            <button class="button button-primary" id="save-statement" type="submit">Stelling aanmaken</button>
        </div>
    </form>
</dialog>

<script>const BASE_PATH = <?= json_encode(BASE_PATH) ?>;</script>
<script src="<?= BASE_PATH ?>/admin/js/stellingen.js"></script>

</body>
</html>
