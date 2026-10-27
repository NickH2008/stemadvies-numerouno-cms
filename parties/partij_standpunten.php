<?php
$e = fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

$flashFor = function (string $section) use ($flash, $e): string {
    if (empty($flash) || ($flash['section'] !== $section && !($section === 'top' && $flash['section'] === ''))) {
        return '';
    }
    $role = $flash['type'] === 'error' ? 'alert' : 'status';
    return '<p class="ph-flash is-' . $e($flash['type']) . '" role="' . $role . '">' . $e($flash['message']) . '</p>';
};

$lastLogin = !empty($user['last_login_at']) ? date('d-m-Y \o\m H:i', strtotime($user['last_login_at'])) : 'Onbekend';
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($party['name']) ?> | Stemadvies</title>
    <link rel="stylesheet" href="/parties/css/main.css">
    <link rel="stylesheet" href="/parties/css/home.css">
</head>
<body class="party-home">
<?php include __DIR__ . '/component_parties/sidebar.php'; ?>

<main>

</main>

<script>
    // Show a preview of the chosen logo before uploading
    document.getElementById('logo-input').addEventListener('change', (event) => {
        const file = event.target.files[0];
        if (!file) return;

        const image = document.createElement('img');
        image.src = URL.createObjectURL(file);
        image.alt = 'Voorbeeld nieuw logo';
        document.getElementById('logo-preview').replaceChildren(image);
        document.getElementById('logo-name').textContent = file.name;
    });

    // Highlight the sidebar link of the section in view
    const links = [...document.querySelectorAll('.sb-link')];
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            links.forEach((link) => link.classList.toggle('is-active', link.hash === '#' + entry.target.id));
        });
    }, { rootMargin: '-40% 0px -55% 0px' });
    document.querySelectorAll('#overzicht, #gegevens, #inloggen').forEach((section) => observer.observe(section));
</script>
</body>
</html>
