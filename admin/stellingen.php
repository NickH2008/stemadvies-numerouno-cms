<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Stellingen</title>
    <link rel="stylesheet" href="/parties/css/main.css">
    <link rel="stylesheet" href="/admin/css/stellingen.css">
</head>
<body>
<?php include __DIR__ . '/../component_admin/sidebar.php'; ?>

<main class="parties-page">
    <div>
    <header class="page-heading">
        <div>
            <h1>Stellingen</h1>
            <p>Beheer de politieke stellingen</p>
        </div>
        <button class="add-party-button" type="button" id="add-party">
            <span aria-hidden="true">+</span> Toevoegen
        </button>
    </header>


    <div class="toolbar">
        <label class="search-box">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path d="m20 20-4-4"/>
            </svg>
            <input class="search-input" id="party-search" type="search" placeholder="Zoek een partij..."
                   autocomplete="off" aria-label="Zoek een partij">
        </label>
    </div>

<div class="stellingen-box">
    <?php if (!empty($statements)): ?>
        <?php foreach ($statements as $statement): ?>
            <div class="stelling">
                <span class="stelling-categorie"><?php echo htmlspecialchars($statement['category_name']); ?></span>
                <p class="stelling-tekst"><?php echo htmlspecialchars($statement['text']); ?></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Geen stellingen gevonden.</p>
    <?php endif; ?>
</div>

</body>
</html>