<?php
require_once __DIR__ . '/../includes/bootstrap.php';
requireAdmin();
$stats = [
    'users' => (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'menu' => (int) $pdo->query('SELECT COUNT(*) FROM menu_items')->fetchColumn(),
    'tables' => (int) $pdo->query('SELECT COUNT(*) FROM restaurant_tables')->fetchColumn(),
    'reservations' => (int) $pdo->query('SELECT COUNT(*) FROM reservations')->fetchColumn(),
];
require __DIR__ . '/../includes/header.php';
?>
<section>
    <div class="section-title"><span class="eyebrow">Kontrol Merkezi</span><h1>Yönetim Paneli</h1></div>
    <nav class="admin-nav">
        <a class="active" href="/admin/index.php">Özet</a>
        <a href="/admin/menu.php">Menü CRUD</a>
        <a href="/admin/tables.php">Masalar CRUD</a>
        <a href="/admin/reservations.php">Rezervasyonlar CRUD</a>
    </nav>
    <div class="menu-grid">
        <?php foreach ($stats as $label => $count): ?>
            <article class="menu-card"><div><h3><?= e(['users'=>'Kullanıcı','menu'=>'Menü','tables'=>'Masa','reservations'=>'Rezervasyon'][$label]) ?></h3></div><strong><?= $count ?></strong></article>
        <?php endforeach; ?>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>

