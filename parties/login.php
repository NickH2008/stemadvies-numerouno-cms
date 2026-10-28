<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inloggen | Stemadvies</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/parties/css/main.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/parties/css/login.css">
</head>
<body class="login-page">
    <main class="login-shell">
        <a class="login-brand" href="<?= BASE_PATH ?>/" aria-label="Stemadvies">
            <img src="<?= BASE_PATH ?>/admin/assets/logo.png" alt="">
            <span>Stemadvies<small>Beheeromgeving</small></span>
        </a>

        <section class="login-panel" aria-labelledby="login-title">
            <header class="login-heading">
                <p class="login-eyebrow">Beheeromgeving</p>
                <h1 id="login-title">Welkom terug</h1>
                <p>Log in op je account om verder te gaan.</p>
            </header>

            <?php if (!empty($error)): ?>
                <p class="login-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form class="login-form" action="<?= BASE_PATH ?>/login" method="post">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">
                <label for="username">Gebruikersnaam</label>
                <input type="text" name="username" id="username" value="<?= htmlspecialchars($username ?? '', ENT_QUOTES, 'UTF-8') ?>" autocomplete="username" required autofocus>

                <label for="password">Wachtwoord</label>
                <input type="password" name="password" id="password" autocomplete="current-password" required>

                <button type="submit">Inloggen</button>
            </form>
        </section>

        <p class="login-footer">Stemadvies <span aria-hidden="true">&middot;</span> Beheeromgeving</p>
    </main>
</body>
</html>
