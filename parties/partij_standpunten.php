<?php
$e = fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($party['name']) ?> | Standpunten</title>

    <link rel="stylesheet" href="<?= BASE_PATH ?>/parties/css/main.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/parties/css/partij_standpunten.css">
</head>
<body class="party-home">

<?php include __DIR__ . '/component_parties/sidebar.php'; ?>

<main class="party-positions-page" id="top">

    <?php if (!empty($flash)): ?>
        <div class="positions-flash is-<?= $e($flash['type']) ?>"
             role="<?= ($flash['type'] ?? '') === 'error' ? 'alert' : 'status' ?>">
            <?= $e($flash['message'] ?? '') ?>
        </div>
    <?php endif; ?>

    <header class="page-heading">
        <h1>Standpunten</h1>
        <p>Geef per stelling aan wat jouw partij vindt.</p>
    </header>

    <?php if (empty($statements)): ?>
        <p>Er zijn momenteel geen actieve stellingen.</p>
    <?php else: ?>

        <form action="<?= BASE_PATH ?>/partij/standpunten" method="post">
            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">

            <div class="position-list">

                <?php foreach ($statements as $index => $statement): ?>
                    <?php $statementId = (int)$statement['id'];
                    $current = $statement['position'] ?? null; ?>

                    <article class="position-card">
                        <span class="statement-number">
                            <?= $index + 1 ?>
                        </span>

                        <div class="statement-info">
                            <span class="statement-category">
                                <?= $e($statement['category_name'] ?? '') ?>
                            </span>

                            <p class="statement-text">
                                <?= $e($statement['text']) ?>
                            </p>
                        </div>

                        <div class="position-options">

                            <?php foreach ([1 => 'Eens', 0 => 'Neutraal', -1 => 'Oneens'] as $value => $label): ?>
                                <label class="position-option <?= $value === 1 ? 'option-agree' : ($value === 0 ? 'option-neutral' : 'option-disagree') ?>">

                                    <input type="radio" name="positions[<?= $statementId ?>]" value="<?= $value ?>"
                                        <?= $current !== null && (int)$current === $value ? 'checked' : '' ?>
                                           required>

                                    <span><?= $e($label) ?></span>
                                </label>
                            <?php endforeach; ?>

                        </div>
                    </article>

                <?php endforeach; ?>

            </div>

            <button type="submit" class="save-positions-button">
                Standpunten opslaan
            </button>
        </form>

    <?php endif; ?>

</main>

</body>
</html>
