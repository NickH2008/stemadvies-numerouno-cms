<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toegang | Stemadvies</title>
    <link rel="stylesheet" href="/parties/css/main.css">
    <link rel="stylesheet" href="/admin/css/partijen.css">
</head>

<body class="parties-view">
    <?php require __DIR__ . '/../component_admin/sidebar.php'; ?>

    <main class="parties-page">
        <header class="page-heading">
            <div>
                <h1>Toegang</h1>
                <p>Overzicht van alle partijen</p>
            </div>
        </header>

        <section aria-label="Partijen">
            <div class="party-grid">
                <?php foreach (($parties ?? []) as $party): ?>
                    <?php
                    $name = (string) ($party['name'] ?? '');
                    $shortName = (string) ($party['short_name'] ?? $name);
                    $logoPath = trim((string) ($party['logo_path'] ?? ''));
                    $logoUrl = $logoPath === '' ? '' : '/admin/' . preg_replace('#^(?:\./)+#', '', $logoPath);
                    ?>
                    <article class="party-card" data-party-id="<?= (int) ($party['id'] ?? 0) ?>">
                        <div class="party-logo">
                            <?php if ($logoUrl !== ''): ?>
                                <img src="<?= htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8') ?>" alt="">
                            <?php else: ?>
                                <?= htmlspecialchars($shortName, ENT_QUOTES, 'UTF-8') ?>
                            <?php endif; ?>
                        </div>
                        <div class="party-info">
                            <h2 class="party-name"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></h2>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if (empty($parties)): ?>
                <p>Geen partijen gevonden.</p>
            <?php endif; ?>
        </section>
    </main>
</body>

</html>
