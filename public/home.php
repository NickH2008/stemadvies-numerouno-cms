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

<h1>statements</h1>
<?php if (!empty($statements)): ?>
    <ul>
        <?php foreach ($statements as $statement): ?>
            <li><?php echo htmlspecialchars($statement['text']); ?></li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No statements found.</p>
<?php endif; ?>

<h1>Categories</h1>
<?php if (isset($categories) && !empty($categories)): ?>
    <ul>
        <?php foreach ($categories as $category): ?>
            <li><?php echo htmlspecialchars($category['name']); ?></li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No category found.</p>
<?php endif; ?>
</body>
</html>