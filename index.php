<?php
require_once __DIR__ . '/includes/bootstrap.php';

$categories = $pdo->query("SELECT id, name FROM menu_categories ORDER BY name")->fetchAll();
$menu = $pdo->query("SELECT m.*, c.name AS category_name FROM menu_items m JOIN menu_categories c ON c.id=m.category_id WHERE m.is_active=1 ORDER BY c.name, m.name")->fetchAll();
$tables = $pdo->query("SELECT * FROM restaurant_tables WHERE is_available=1 ORDER BY table_number")->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div>
        <span class="eyebrow">Dijital deneyim</span>
        <h1>Masanızı seçin,<br><span>rezervasyonunuzu yapın.</span></h1>
        <p>Güncel menüyü inceleyin ve istediğiniz masa için rezervasyon oluşturun.</p>
        <a class="button" href="#reservation">Rezervasyon Yap</a>
    </div>
    <div class="hero-card">
        <strong>QR Menü</strong>
        <p>Masa seçimi ve güncel fiyatlar tek ekranda.</p>
    </div>
</section>

<section id="menu">
    <div class="section-title">
        <span class="eyebrow">Lezzetlerimiz</span>
        <h2>Dijital Menü</h2>
    </div>
    <?php foreach ($categories as $category): ?>
        <h3 class="category-title"><?= e($category['name']) ?></h3>
        <div class="menu-grid">
            <?php foreach ($menu as $item): ?>
                <?php if ((int) $item['category_id'] === (int) $category['id']): ?>
                    <article class="menu-card">
                        <div>
                            <h3><?= e($item['name']) ?></h3>
                            <p><?= e($item['description']) ?></p>
                        </div>
                        <strong><?= number_format((float) $item['price'], 2, ',', '.') ?> ₺</strong>
                    </article>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</section>

<section id="reservation" class="panel">
    <div class="section-title">
        <span class="eyebrow">Yer ayırın</span>
        <h2>Rezervasyon Oluştur</h2>
    </div>
    <form method="post" action="/reservation-create.php" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <label>Ad Soyad<input name="customer_name" required maxlength="100"></label>
        <label>Telefon<input name="phone" required maxlength="20" pattern="[0-9+() -]{10,20}"></label>
        <label>E-posta<input type="email" name="email" maxlength="100"></label>
        <label>Tarih<input type="date" name="reservation_date" required min="<?= date('Y-m-d') ?>"></label>
        <label>Saat<input type="time" name="reservation_time" required></label>
        <label>Kişi Sayısı<input type="number" name="guest_count" min="1" max="20" required></label>
        <label>Masa
            <select name="table_id" required>
                <option value="">Masa seçin</option>
                <?php foreach ($tables as $table): ?>
                    <option value="<?= (int) $table['id'] ?>"><?= e($table['table_number']) ?> - <?= (int) $table['capacity'] ?> kişilik</option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="full">Not<textarea name="notes" maxlength="500"></textarea></label>
        <button class="button full" type="submit">Rezervasyonu Gönder</button>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

