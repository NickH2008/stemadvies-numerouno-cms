<?php
$sb_party_name = (string)($party['name'] ?? 'Partij');
$sb_short_name = (string)($party['short_name'] ?? '');
$sb_logo_url = $logoUrl ?? '';
$sb_username = (string)($username ?? '');
$sb_initial = mb_strtoupper(mb_substr($sb_username !== '' ? $sb_username : $sb_party_name, 0, 1, 'UTF-8'), 'UTF-8');

$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$currentPath = rtrim($currentPath, '/') ?: '/';

$sb_items = [
    'Partijgegevens' => ['/partij', 'flag'],
    'Standpunten' => ['/partij_standpunten', 'key'],
];

function sb_party_icon(string $name): string
{
    $s = 'width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';

    switch ($name) {
        case 'grid':
            return "<svg $s><rect x='4' y='4' width='16' height='16' rx='2'/><path d='M12 4v16M4 12h16'/></svg>";

        case 'flag':
            return "<svg $s><path d='M6 3v18'/><path d='M6 4h12l-2.5 4 2.5 4H6' fill='currentColor'/></svg>";

        case 'key':
            return "<svg $s><circle cx='8' cy='15' r='4' fill='currentColor'/><path d='M11 12l9-9M16 7l3 3'/></svg>";
    }

    return '';
}

?>

<aside class="sb" aria-label="Partijomgeving navigatie">

    <div class="sb-brand">
        <div class="sb-logo sb-logo-party">
            <?php if ($sb_logo_url !== ''): ?>
                <img src="<?= htmlspecialchars($sb_logo_url, ENT_QUOTES, 'UTF-8') ?>" alt="">
            <?php else: ?>
                <span><?= htmlspecialchars(mb_substr($sb_short_name, 0, 3, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </div>

        <div>
            <div class="sb-brand-name"><?= htmlspecialchars($sb_party_name, ENT_QUOTES, 'UTF-8') ?></div>
            <div class="sb-brand-sub">Partijomgeving</div>
        </div>
    </div>

    <nav class="sb-nav">
        <div class="sb-section">Mijn partij</div>

        <?php
        $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        ?>

        <?php foreach ($sb_items as $label => [$href, $icon]): ?>
            <?php
            $hrefPath = rtrim($href, '/') ?: '/';
            $isActive = $currentPath === $hrefPath;
            ?>

            <a class="sb-link<?= $isActive ? ' is-active' : '' ?>"
               href="<?= htmlspecialchars(BASE_PATH . $href, ENT_QUOTES, 'UTF-8') ?>"
               data-icon="<?= htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') ?>">
                <?= sb_party_icon($icon) ?>
                <span><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="sb-user">

        <div class="sb-avatar">
            <?php if ($sb_logo_url !== ''): ?>
                <img src="<?= htmlspecialchars($sb_logo_url, ENT_QUOTES, 'UTF-8') ?>"
                     alt="<?= htmlspecialchars($sb_party_name, ENT_QUOTES, 'UTF-8') ?> logo">
            <?php else: ?>
                <?= htmlspecialchars($sb_initial, ENT_QUOTES, 'UTF-8') ?>
            <?php endif; ?>
        </div>


        <div class="sb-user-info">
            <div class="sb-user-name"><?= htmlspecialchars($sb_username, ENT_QUOTES, 'UTF-8') ?></div>
        </div>

        <a class="sb-logout" href="<?= BASE_PATH ?>/logout" aria-label="Uitloggen" title="Uitloggen">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
            </svg>
        </a>
    </div>

</aside>

<style>

    .sb-avatar {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
    }

    .sb-avatar img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

</style>