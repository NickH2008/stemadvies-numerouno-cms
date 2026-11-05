<?php
$overview = $overview ?? ['total_submissions' => 0, 'average_x' => 0, 'average_y' => 0, 'quadrants' => [], 'top_parties' => []];
$radar = $radar ?? ['labels' => [], 'voter_scores' => [], 'voter_agree_pct' => [], 'categories' => []];
$statements = $statements ?? [];
$voterPoints = $voterPoints ?? [];
$partyPoints = $partyPoints ?? [];

$totalSubmissions = (int)($overview['total_submissions'] ?? 0);
$avgX = (float)($overview['average_x'] ?? 0);
$avgY = (float)($overview['average_y'] ?? 0);

// Economic / Cultural description
$econLabel = abs($avgX) < 0.15 ? 'Centrum' : ($avgX < 0 ? 'Links (' . round($avgX, 2) . ')' : 'Rechts (' . round($avgX, 2) . ')');
$cultLabel = abs($avgY) < 0.15 ? 'Centrum' : ($avgY < 0 ? 'Conservatief (' . round($avgY, 2) . ')' : 'Progressief (' . round($avgY, 2) . ')');

$topParty = !empty($overview['top_parties']) ? $overview['top_parties'][0] : null;

$jsonData = json_encode([
    'overview' => $overview,
    'radar' => $radar,
    'voter_points' => $voterPoints,
    'party_points' => $partyPoints,
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Statistieken & Stemgedrag | Stemadvies</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/parties/css/main.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/admin/css/dashboard.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/admin/css/statistieken.css">
</head>
<body class="admin-dashboard">
<?php include __DIR__ . '/../component_admin/sidebar.php'; ?>

<main class="stat-main">
    <header class="stat-header">
        <div>
            <h1>Statistieken & Stemgedrag</h1>
            <p>Geaggregeerd en anoniem overzicht van alle ingevulde stemadviezen</p>
        </div>
        <div class="stat-header-actions">
            <button type="button" id="btnResetData" class="btn-reset-data" title="Wis alle ingezonden stemmen uit de database voor schone testdata">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="3 6 5 6 21 6"></polyline>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                </svg>
                Wis testdata
            </button>
            <div class="privacy-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
                100% Anoniem & Privacy-vriendelijk (geen persoonsgegevens)
            </div>
        </div>
    </header>

    <!-- Top KPI cards -->
    <section class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-label">Totaal Ingevulde Adviezen</div>
            <div class="kpi-val"><?= number_format($totalSubmissions) ?></div>
            <div class="kpi-sub"><?= $totalSubmissions === 1 ? '1 inzending geregistreerd' : $totalSubmissions . ' anonieme kiezers' ?></div>
        </div>

        <div class="kpi-card">
            <div class="kpi-label">Gemiddeld Politiek Profiel</div>
            <div class="kpi-val" style="font-size: 20px;"><?= htmlspecialchars($econLabel) ?></div>
            <div class="kpi-sub"><?= htmlspecialchars($cultLabel) ?></div>
        </div>

        <div class="kpi-card">
            <div class="kpi-label">Meest Voorkomende Match</div>
            <div class="kpi-val" style="font-size: 22px;">
                <?= $topParty ? htmlspecialchars($topParty['name']) : 'Nog geen data' ?>
            </div>
            <div class="kpi-sub">
                <?= $topParty ? $topParty['percentage'] . '% van alle stemmers (#1 match)' : 'Wacht op inzendingen' ?>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-label">Data Verzameling</div>
            <div class="kpi-val" style="font-size: 20px; color: var(--stat-green);">Actief</div>
            <div class="kpi-sub">Automatische synchronisatie met MAUI-app</div>
        </div>
    </section>

    <!-- Main Charts Row -->
    <section class="charts-row">
        <!-- 1. Politiek Spectrum & Spider Grafiek (met toggle) -->
        <div class="chart-panel">
            <div class="chart-panel-heading">
                <div>
                    <h2 id="chartHeading">Politiek Spectrum (Windroos)</h2>
                    <span id="chartSubheading">Gemiddelde keuze en politieke partijen op het kompas</span>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 12px; font-weight: 600; color: var(--stat-muted);">Spider Graph</span>
                    <label class="switch-toggle" title="Schakel de spider graph in of uit">
                        <input type="checkbox" id="spiderToggle">
                        <span class="switch-slider"></span>
                    </label>
                </div>
            </div>

            <div class="compass-container">
                <canvas id="compassCanvas" class="compass-canvas"></canvas>
            </div>

            <div class="legend-row">
                <div id="legend-spider" class="legend-item" style="display: none;">
                    <span class="legend-dot" style="background: rgba(237, 81, 90, 0.7); border: 1px solid #ed515a;"></span>
                    <span>Stemverdeling (Spider web)</span>
                </div>
                <div id="legend-average" class="legend-item">
                    <span class="legend-dot dot-gold"></span>
                    <strong style="color: #ffbe0b;">Gemiddelde keuze</strong>
                </div>
                <div id="legend-parties" class="legend-item">
                    <span class="legend-dot dot-white"></span>
                    <span>Politieke Partijen</span>
                </div>
            </div>

            <!-- Kwadranten overzicht: Windroos (5 categorieën) -->
            <div id="distribution-compass" class="quadrant-distribution">
                <?php foreach (($overview['quadrants'] ?? []) as $qName => $qCount): ?>
                    <?php $qPct = $totalSubmissions > 0 ? round(($qCount / $totalSubmissions) * 100, 1) : 0; ?>
                    <div class="quadrant-box">
                        <div class="quadrant-box-title"><?= htmlspecialchars($qName) ?></div>
                        <div class="quadrant-box-val"><?= $qPct ?>% <span style="font-size: 11px; font-weight: normal; color: var(--stat-muted);">(<?= $qCount ?>)</span></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Kwadranten overzicht: Spider Graph (4 kwadrant scores) -->
            <div id="distribution-spider" class="quadrant-distribution" style="display: none;">
                <div class="quadrant-box">
                    <div class="quadrant-box-title">Prog - Rechts</div>
                    <div class="quadrant-box-val"><?= $radar['voter_scores'][0] ?? 0 ?>%</div>
                </div>
                <div class="quadrant-box">
                    <div class="quadrant-box-title">Cons - Rechts</div>
                    <div class="quadrant-box-val"><?= $radar['voter_scores'][1] ?? 0 ?>%</div>
                </div>
                <div class="quadrant-box">
                    <div class="quadrant-box-title">Cons - Links</div>
                    <div class="quadrant-box-val"><?= $radar['voter_scores'][2] ?? 0 ?>%</div>
                </div>
                <div class="quadrant-box">
                    <div class="quadrant-box-title">Prog - Links</div>
                    <div class="quadrant-box-val"><?= $radar['voter_scores'][3] ?? 0 ?>%</div>
                </div>
            </div>
        </div>

        <!-- 2. Partij Matching Verdeling -->
        <div class="chart-panel">
            <div class="chart-panel-heading">
                <div>
                    <h2>Partij Matching Verdeling</h2>
                    <span>Hoe vaak elke partij als #1 match naar voren komt</span>
                </div>
            </div>

            <?php if (empty($overview['top_parties'])): ?>
                <p style="color: var(--stat-muted); font-size: 13px; margin-top: 15px;">Er zijn nog geen stemadviezen voltooid.</p>
            <?php else: ?>
                <div class="top-parties-list" style="margin-top: 10px;">
                    <?php foreach ($overview['top_parties'] as $idx => $p): ?>
                        <div class="party-match-row">
                            <div class="party-rank">#<?= $idx + 1 ?></div>
                            <div class="party-name"><?= htmlspecialchars($p['name']) ?> <span style="color: var(--stat-muted); font-size: 12px;">(<?= htmlspecialchars($p['short_name']) ?>)</span></div>
                            <div class="party-bar-container">
                                <div class="party-bar-fill" style="width: <?= min(100, max(4, $p['percentage'])) ?>%;"></div>
                            </div>
                            <div class="party-pct"><?= $p['percentage'] ?>%</div>
                            <div style="font-size: 12px; color: var(--stat-muted); width: 50px; text-align: right;"><?= $p['count'] ?>x</div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Section: Statements Breakdown Table -->
    <section class="table-panel">
        <div class="chart-panel-heading">
            <div>
                <h2>Stemgedrag per Stelling</h2>
                <span>Uitsplitsing van Eens (Groen), Geen mening (Grijs) en Oneens (Rood)</span>
            </div>
        </div>

        <?php if (empty($statements)): ?>
            <p style="color: var(--stat-muted); font-size: 13px;">Geen actieve stellingen gevonden.</p>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th style="width: 140px;">Thema</th>
                            <th>Stelling</th>
                            <th style="width: 90px; text-align: center;">Ingevuld</th>
                            <th style="width: 220px;">Verdeling (% Eens / Neutraal / Oneens)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($statements as $st): ?>
                            <tr>
                                <td style="color: var(--stat-muted); font-weight: 600;"><?= htmlspecialchars((string)(!empty($st['sort_order']) ? $st['sort_order'] : ($st['id'] ?? ''))) ?></td>
                                <td><span style="background: rgba(255,255,255,0.06); padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 600;"><?= htmlspecialchars($st['category']) ?></span></td>
                                <td><?= htmlspecialchars($st['text']) ?></td>
                                <td style="text-align: center; font-weight: 600;"><?= $st['total'] ?></td>
                                <td>
                                    <?php if ($st['total'] === 0): ?>
                                        <span style="color: var(--stat-muted); font-size: 12px;">Geen antwoorden</span>
                                    <?php else: ?>
                                        <div style="display: flex; flex-direction: column; gap: 4px;">
                                            <div class="split-bar">
                                                <div class="bar-agree" style="width: <?= $st['agree_pct'] ?>%;" title="Eens: <?= $st['agree_pct'] ?>% (<?= $st['agree'] ?>)"></div>
                                                <div class="bar-neutral" style="width: <?= $st['neutral_pct'] ?>%;" title="Geen mening: <?= $st['neutral_pct'] ?>% (<?= $st['neutral'] ?>)"></div>
                                                <div class="bar-disagree" style="width: <?= $st['disagree_pct'] ?>%;" title="Oneens: <?= $st['disagree_pct'] ?>% (<?= $st['disagree'] ?>)"></div>
                                            </div>
                                            <div style="display: flex; justify-content: space-between; font-size: 10px; color: var(--stat-muted);">
                                                <span style="color: var(--stat-green); font-weight: 600;"><?= $st['agree_pct'] ?>% eens</span>
                                                <span><?= $st['neutral_pct'] ?>%</span>
                                                <span style="color: var(--stat-red); font-weight: 600;"><?= $st['disagree_pct'] ?>% oneens</span>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>

<script>const BASE_PATH = <?= json_encode(BASE_PATH) ?>;</script>
<script id="statistics-data" type="application/json"><?= $jsonData ?></script>
<script src="<?= BASE_PATH ?>/admin/js/chart.min.js"></script>
<script src="<?= BASE_PATH ?>/admin/js/statistieken.js"></script>
</body>
</html>
