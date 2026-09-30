<?php
$sb_app_name = 'Stemadvies';
$sb_logo_path = '/admin/assets/logo.png';
$sb_logout = '/login.php';

$sb_items = [
    'Dashboard' => ['/admin/admin-dashboard', 'grid'],
    'Partijen' => ['/admin/partijen', 'flag'],
    'Stellingen' => ['/admin/stellingen', 'list'],
    'Standpunten' => ['/admin/standpunten', 'spark'],
    'Toegang' => ['/admin/toegang', 'key'],
];

$sb_current = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

if ($sb_current === '' || $sb_current === '/index.php') {
    $sb_current = '/';
}

function sb_icon(string $name): string
{
    $s = 'width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';

    switch ($name) {
        case 'grid':
            return "<svg $s><rect x='4' y='4' width='16' height='16' rx='2'/><path d='M12 4v16M4 12h16'/></svg>";

        case 'flag':
            return "<svg $s><path d='M6 3v18'/><path d='M6 4h12l-2.5 4 2.5 4H6' fill='currentColor'/></svg>";

        case 'list':
            return "<svg $s><path d='M5 7h14M5 12h14M5 17h14'/></svg>";

        case 'spark':
            return "<svg $s><path d='M12 3c.6 4.6 2.4 6.4 9 9-6.6 2.6-8.4 4.4-9 9-.6-4.6-2.4-6.4-9-9 6.6-2.6 8.4-4.4 9-9z' fill='currentColor'/></svg>";

        case 'key':
            return "<svg $s><circle cx='8' cy='15' r='4' fill='currentColor'/><path d='M11 12l9-9M16 7l3 3'/></svg>";
    }

    return '';
}

?>

<aside class="sb" aria-label="Beheeromgeving navigatie">

    <div class="sb-brand">
        <div class="sb-logo">
            <?php if ($sb_logo_path): ?>
                <img src="<?= htmlspecialchars($sb_logo_path) ?>" alt="">
            <?php else: ?>
                <span>NJ</span>
            <?php endif; ?>
        </div>

        <div>
            <div class="sb-brand-name"><?= htmlspecialchars($sb_app_name) ?></div>
        </div>
    </div>

    <nav class="sb-nav">
        <div class="sb-section">Beheeromgeving</div>

        <?php foreach ($sb_items as $label => [$file, $icon]): ?>
            <a
                    class="sb-link<?= $sb_current === $file ? ' is-active' : '' ?>"
                    href="<?= htmlspecialchars($file) ?>"
                    data-icon="<?= $icon ?>"
                <?= $sb_current === $file ? 'aria-current="page"' : '' ?>
            >
                <?= sb_icon($icon) ?>
                <span><?= htmlspecialchars($label) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="sb-user">
        <div class="sb-avatar">A</div>

        <div class="sb-user-info">
            <div class="sb-user-name">Beheerder</div>
            <div class="sb-user-role">Uitloggen</div>
        </div>

        <a
                class="sb-logout"
                href="/logout.php"
                aria-label="Uitloggen"
                title="Uitloggen"
        >
            <svg
                    width="18"
                    height="18"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
            >
                <path d="M5 12h14M13 6l6 6-6 6"/>
            </svg>
        </a>
    </div>

</aside>
