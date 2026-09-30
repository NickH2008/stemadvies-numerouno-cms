<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Stellingen</title>
    <link rel="stylesheet" href="/public/css/main.css">
    <link rel="stylesheet" href="/admin/css/stellingen.css">
</head>
<body>
<?php include __DIR__ . '/../component_admin/sidebar.php'; ?>
<div class="stellingen-header">
    <h1>Stellingen</h1>
    <h2>Beheer de politieke stellingen</h2>

</div>

<div class="stellingen-header2">
    <input type="text" placeholder="Search..">
    <div class="stellingen-button">
        <button id="stelling-toevoegen">+ Toevoegen</button>
    </div>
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