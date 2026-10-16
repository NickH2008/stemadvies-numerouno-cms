<?php
$e = fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

$flashFor = function (string $section) use ($flash, $e): string {
    if (empty($flash) || ($flash['section'] !== $section && !($section === 'top' && $flash['section'] === ''))) {
        return '';
    }
    $role = $flash['type'] === 'error' ? 'alert' : 'status';
    return '<p class="ph-flash is-' . $e($flash['type']) . '" role="' . $role . '">' . $e($flash['message']) . '</p>';
};

$lastLogin = !empty($user['last_login_at']) ? date('d-m-Y \o\m H:i', strtotime($user['last_login_at'])) : 'Onbekend';
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($party['name']) ?> | Stemadvies</title>
    <link rel="stylesheet" href="/parties/css/main.css">
    <link rel="stylesheet" href="/parties/css/home.css">
</head>
<body class="party-home">
    <?php include __DIR__ . '/component_parties/sidebar.php'; ?>

    <main class="ph-main">
        <?= $flashFor('top') ?>

        <section class="ph-hero" id="overzicht" aria-labelledby="ph-title">
            <div class="ph-hero-logo">
                <?php if ($logoUrl !== ''): ?>
                    <img src="<?= $e($logoUrl) ?>" alt="Logo van <?= $e($party['name']) ?>">
                <?php else: ?>
                    <span><?= $e($party['short_name']) ?></span>
                <?php endif; ?>
            </div>

            <div class="ph-hero-text">
                <p class="ph-eyebrow">Welkom terug</p>
                <h1 id="ph-title"><?= $e($party['name']) ?></h1>
                <p class="ph-meta">
                    <span><?= $e($party['short_name']) ?></span>
                    <?php if (!empty($party['website'])): ?>
                        <span aria-hidden="true">&middot;</span>
                        <a href="<?= $e($party['website']) ?>" target="_blank" rel="noopener"><?= $e(preg_replace('#^https?://(www\.)?#i', '', rtrim($party['website'], '/'))) ?></a>
                    <?php endif; ?>
                </p>
                <p class="ph-meta-small">Ingelogd als <strong><?= $e($username) ?></strong> &middot; laatste login <?= $e($lastLogin) ?></p>
            </div>

            <a class="ph-btn ph-btn-ghost ph-logout" href="/logout">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
                </svg>
                Uitloggen
            </a>
        </section>

        <section class="ph-section" id="gegevens" aria-labelledby="gegevens-title">
            <header class="ph-section-head">
                <h2 id="gegevens-title">Partijgegevens</h2>
                <p>Zo wordt je partij getoond aan kiezers in het stemadvies.</p>
            </header>
            <?= $flashFor('gegevens') ?>

            <div class="ph-grid">
                <form class="ph-card ph-form" action="/partij/logo" method="post" enctype="multipart/form-data">
                    <h3>Logo</h3>
                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                    <div class="ph-logo-edit">
                        <div class="ph-logo-preview" id="logo-preview">
                            <?php if ($logoUrl !== ''): ?>
                                <img src="<?= $e($logoUrl) ?>" alt="Huidig logo">
                            <?php else: ?>
                                <span><?= $e($party['short_name']) ?></span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="ph-file">
                                <input type="file" name="logo" id="logo-input" accept="image/png,image/jpeg,image/webp,image/gif" required>
                                <span>Kies afbeelding</span>
                            </label>
                            <p class="ph-hint" id="logo-name">PNG, JPG, WEBP of GIF, maximaal 2 MB. Vierkant werkt het best.</p>
                        </div>
                    </div>
                    <button class="ph-btn" type="submit">Logo uploaden</button>
                </form>

                <form class="ph-card ph-form" action="/partij/gegevens" method="post">
                    <h3>Algemeen</h3>
                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">

                    <label for="name">Partijnaam</label>
                    <input type="text" id="name" name="name" value="<?= $e($party['name']) ?>" maxlength="100" required>

                    <label for="short_name">Afkorting</label>
                    <input type="text" id="short_name" name="short_name" value="<?= $e($party['short_name']) ?>" maxlength="20" required>

                    <label for="website">Website</label>
                    <input type="text" id="website" name="website" value="<?= $e($party['website'] ?? '') ?>" maxlength="255" placeholder="https://www.jouwpartij.nl" inputmode="url">

                    <button class="ph-btn" type="submit">Gegevens opslaan</button>
                </form>
            </div>
        </section>

        <section class="ph-section" id="inloggen" aria-labelledby="inloggen-title">
            <header class="ph-section-head">
                <h2 id="inloggen-title">Inloggegevens</h2>
                <p>Wijzig je gebruikersnaam of wachtwoord.</p>
            </header>
            <?= $flashFor('inloggen') ?>

            <div class="ph-grid">
                <form class="ph-card ph-form" action="/partij/gebruikersnaam" method="post">
                    <h3>Gebruikersnaam</h3>
                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">

                    <label for="username">Gebruikersnaam</label>
                    <input type="text" id="username" name="username" value="<?= $e($username) ?>" minlength="3" maxlength="50" pattern="[A-Za-z0-9._\-]{3,50}" autocomplete="username" required>
                    <p class="ph-hint">Letters, cijfers, punt, streepje of underscore.</p>

                    <button class="ph-btn" type="submit">Gebruikersnaam opslaan</button>
                </form>

                <form class="ph-card ph-form" action="/partij/wachtwoord" method="post">
                    <h3>Wachtwoord</h3>
                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">

                    <label for="current_password">Huidig wachtwoord</label>
                    <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>

                    <label for="new_password">Nieuw wachtwoord</label>
                    <input type="password" id="new_password" name="new_password" minlength="8" autocomplete="new-password" required>

                    <label for="confirm_password">Herhaal nieuw wachtwoord</label>
                    <input type="password" id="confirm_password" name="confirm_password" minlength="8" autocomplete="new-password" required>

                    <button class="ph-btn" type="submit">Wachtwoord wijzigen</button>
                </form>
            </div>
        </section>
    </main>

    <script>
        // Show a preview of the chosen logo before uploading
        document.getElementById('logo-input').addEventListener('change', (event) => {
            const file = event.target.files[0];
            if (!file) return;

            const image = document.createElement('img');
            image.src = URL.createObjectURL(file);
            image.alt = 'Voorbeeld nieuw logo';
            document.getElementById('logo-preview').replaceChildren(image);
            document.getElementById('logo-name').textContent = file.name;
        });

        // Highlight the sidebar link of the section in view
        const links = [...document.querySelectorAll('.sb-link')];
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                links.forEach((link) => link.classList.toggle('is-active', link.hash === '#' + entry.target.id));
            });
        }, { rootMargin: '-40% 0px -55% 0px' });
        document.querySelectorAll('#overzicht, #gegevens, #inloggen').forEach((section) => observer.observe(section));
    </script>
</body>
</html>
