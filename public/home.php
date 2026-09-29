<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>home</title>
</head>
<body>
<h1>home</h1>
<?php if (isset($parties) && !empty($parties)): ?>
    <ul>
        <?php foreach ($parties as $party): ?>
            <li><?php echo htmlspecialchars($party['name']); ?></li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No parties found.</p>
<?php endif; ?>
</body>
</html>