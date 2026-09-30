<?php

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

<?php if (isset($username) && !empty($username)): ?>
    <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
    <a href="/logout">Logout</a>
<?php else: ?>
    <p>No username found.</p>
<?php endif; ?>

</body>
</html>
