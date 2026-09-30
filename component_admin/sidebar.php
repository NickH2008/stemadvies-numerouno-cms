<?php
$sb_app_name = 'Stemadvies';
$sb_logo_path = '/admin/assets/logo.png';
$sb_logout = '/login.php';

$sb_items = [
    'Dashboard' => ['/', 'grid'],
    'Partijen' => ['/admin/partijen.php', 'flag'],
    'Stellingen' => ['/admin/stellingen.php', 'list'],
    'Standpunten' => ['/admin/standpunten.php', 'spark'],
    'Toegang' => ['/admin/toegang.php', 'key'],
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

<style>
    :root {
        --sb-width: 248px;
        --sb-bg: #121322;
        --sb-line: #1f1f2e;
        --sb-text: #f2f2f7;
        --sb-muted: #7c7c9c;
        --sb-label: #5f5f82;
        --sb-accent: #e5484d;
    }

    body {
        padding-left: var(--sb-width);
    }

    .sb {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: var(--sb-width);
        height: 100vh;
        height: 100dvh;
        display: flex;
        flex-direction: column;
        background: var(--sb-bg);
        border-right: 1px solid var(--sb-line);
        font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--sb-text);
        z-index: 100;
        box-sizing: border-box;
    }

    .sb *,
    .sb *::before,
    .sb *::after {
        box-sizing: border-box;
    }

    .sb-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 18px 16px;
    }

    .sb-logo {
        width: 40px;
        height: 40px;
        flex: none;
        border-radius: 10px;
        background: #2a2a2e;
        display: grid;
        place-items: center;
        overflow: hidden;
        position: relative;
        font-weight: 800;
        font-size: 15px;
        letter-spacing: -1px;
    }

    .sb-logo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .sb-logo::after {
        content: '';
        position: absolute;
        top: 7px;
        right: 8px;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--sb-accent);
    }

    .sb-logo img + span,
    .sb-logo:has(img)::after {
        display: none;
    }

    .sb-brand-name {
        font-size: 15px;
        font-weight: 700;
        line-height: 1.25;
    }

    .sb-nav {
        flex: 1;
        overflow-y: auto;
        padding: 22px 12px;
        border-top: 1px solid var(--sb-line);
    }

    .sb-section {
        margin: 0 0 12px 12px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--sb-label);
    }

    .sb-link {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 14px;
        margin-bottom: 8px;
        border: 1px solid transparent;
        border-radius: 10px;
        color: var(--sb-muted);
        font-size: 15px;
        font-weight: 500;
        text-decoration: none;
        transition: background .15s, color .15s;
    }

    .sb-link svg {
        flex: none;
    }

    .sb-link:hover {
        background: rgba(255, 255, 255, .04);
        color: var(--sb-text);
    }

    .sb-link:focus-visible {
        outline: 2px solid var(--sb-accent);
        outline-offset: 2px;
    }

    .sb-link.is-active {
        color: var(--sb-text);
        background: linear-gradient(
                90deg,
                rgba(229, 72, 77, .20),
                rgba(229, 72, 77, .06)
        );
        border-color: rgba(229, 72, 77, .35);
    }

    .sb-link.is-active svg {
        color: var(--sb-accent);
    }

    .sb-link[data-icon='key'] svg {
        color: #f0b429;
    }

    .sb-user {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 18px;
        border-top: 1px solid var(--sb-line);
    }

    .sb-avatar {
        width: 34px;
        height: 34px;
        flex: none;
        border-radius: 50%;
        display: grid;
        place-items: center;
        font-size: 12px;
        font-weight: 700;
        background: linear-gradient(135deg, #e5484d, #b4232a);
        color: #fff;
    }

    .sb-user-info {
        flex: 1;
        min-width: 0;
    }

    .sb-user-name {
        font-size: 13.5px;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sb-user-role {
        font-size: 12px;
        color: var(--sb-muted);
    }

    .sb-logout {
        color: var(--sb-muted);
        display: grid;
        place-items: center;
        padding: 4px;
        border-radius: 6px;
        text-decoration: none;
    }

    .sb-logout:hover {
        color: var(--sb-text);
    }

    .sb-logout:focus-visible {
        outline: 2px solid var(--sb-accent);
    }
</style>