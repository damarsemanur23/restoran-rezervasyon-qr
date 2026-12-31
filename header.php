<?php
$user = currentUser();
$flash = flashMessage();
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QR Masa Rezervasyon</title>
    <link rel="stylesheet" href="/assets/styles.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="/index.php">QR <span>Restoran</span></a>
    <nav>
        <a href="/index.php#menu">Dijital Menü</a>
        <a href="/index.php#reservation">Rezervasyon</a>
        <?php if ($user): ?>
            <?php if ($user['role'] === 'admin'): ?><a href="/admin/index.php">Yönetim</a><?php endif; ?>
            <a href="/logout.php">Çıkış (<?= e($user['name']) ?>)</a>
        <?php else: ?>
            <a href="/login.php">Giriş</a>
            <a class="button small" href="/register.php">Kayıt Ol</a>
        <?php endif; ?>
    </nav>
</header>
<main>
<?php if ($flash): ?>
    <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>

