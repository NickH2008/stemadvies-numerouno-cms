<?php
$partyCount = (int) ($partyCount ?? 0);
$statementCount = (int) ($statementCount ?? 0);
$positionCount = (int) ($positionCount ?? 0);
$submissionCount = (int) ($submissionCount ?? 0);
$categoryNames = (array) ($categoryNames ?? []);
$recentStatements = (array) ($recentStatements ?? []);
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Stemadvies</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/parties/css/main.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/admin/css/dashboard.css">
</head>
<body class="admin-dashboard">
<?php include __DIR__ . '/../component_admin/sidebar.php'; ?>

<main class="dashboard-main">
    <header class="dashboard-heading">
        <div>
            <h1>Dashboard</h1>
            <p>Overzicht van de Stemadvies beheeromgeving</p>
        </div>
    </header>

    <section class="dashboard-stats" aria-label="Overzicht">
        <a class="stat-card" href="<?= BASE_PATH ?>/admin/partijen">
            <span class="stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 21V4"/><path d="M5 5h13l-2.5 4L18 13H5" fill="currentColor" stroke="none"/></svg>
            </span>
            <span class="stat-copy"><strong><?= number_format($partyCount) ?></strong><span>Politieke partijen</span></span>
            <span class="stat-arrow" aria-hidden="true">&rarr;</span>
        </a>
        <a class="stat-card" href="<?= BASE_PATH ?>/admin/stellingen">
            <span class="stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M8 6h12M8 12h12M8 18h12"/><path d="M4 6h.01M4 12h.01M4 18h.01" stroke-width="3"/></svg>
            </span>
            <span class="stat-copy"><strong><?= number_format($statementCount) ?></strong><span>Stellingen</span></span>
            <span class="stat-arrow" aria-hidden="true">&rarr;</span>
        </a>
        <a class="stat-card" href="<?= BASE_PATH ?>/admin/standpunten">
            <span class="stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.5c.7 4.5 2.5 6.3 9 9.5-6.5 3.2-8.3 5-9 9.5C11.3 17 9.5 15.2 3 12c6.5-3.2 8.3-5 9-9.5Z"/></svg>
            </span>
            <span class="stat-copy"><strong><?= number_format($positionCount) ?></strong><span>Standpunten</span></span>
            <span class="stat-arrow" aria-hidden="true">&rarr;</span>
        </a>
        <a class="stat-card" href="<?= BASE_PATH ?>/admin/statistieken">
            <span class="stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/></svg>
            </span>
            <span class="stat-copy"><strong><?= number_format($submissionCount) ?></strong><span>Ingevulde adviezen</span></span>
            <span class="stat-arrow" aria-hidden="true">&rarr;</span>
        </a>
    </section>

    <section class="recent-panel" aria-labelledby="recent-title">
        <header class="recent-heading">
            <h2 id="recent-title">Recente stellingen</h2>
            <a href="<?= BASE_PATH ?>/admin/stellingen">Alles bekijken <span aria-hidden="true">&rarr;</span></a>
        </header>

        <?php if ($recentStatements === []): ?>
            <p class="recent-empty">Er zijn nog geen stellingen toegevoegd.</p>
        <?php else: ?>
            <div class="recent-list" role="table" aria-label="Recente stellingen">
                <div class="visually-hidden" role="row">
                    <span role="columnheader">Categorie</span>
                    <span role="columnheader">Stelling</span>
                    <span role="columnheader">Status</span>
                </div>
                <?php foreach ($recentStatements as $statement): ?>
                    <?php
                    $categoryName = $categoryNames[(int) ($statement['category_id'] ?? 0)] ?? 'Overig';
                    $isActive = !empty($statement['is_active']);
                    ?>
                    <div class="recent-row" role="row">
                        <span class="recent-category" role="cell"><?= htmlspecialchars($categoryName, ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="recent-text" role="cell"><?= htmlspecialchars((string) ($statement['text'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="recent-status<?= $isActive ? ' is-active' : '' ?>" role="cell"><?= $isActive ? 'Actief' : 'Inactief' ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>