<?php
require_once __DIR__ . '/../includes/bootstrap.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfValidate();
    $action = postString('action', 20);
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($action === 'create' || $action === 'update') {
        $name = postString('name', 120);
        $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
        $description = postString('description', 500);
        $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        if ($name === '' || !$categoryId || $price === false || $price < 0) {
            flash('Menü bilgilerini kontrol edin.', 'error');
            redirect('/admin/menu.php');
        }
        if ($action === 'create') {
            $stmt = $pdo->prepare('INSERT INTO menu_items (category_id,name,description,price,is_active) VALUES (?,?,?,?,?)');
            $stmt->execute([$categoryId, $name, $description, $price, $isActive]);
        } else {
            $stmt = $pdo->prepare('UPDATE menu_items SET category_id=?,name=?,description=?,price=?,is_active=? WHERE id=?');
            $stmt->execute([$categoryId, $name, $description, $price, $isActive, $id]);
        }
        flash('Menü kaydı güncellendi.');
    } elseif ($action === 'delete' && $id) {
        $pdo->prepare('DELETE FROM menu_items WHERE id=?')->execute([$id]);
        flash('Menü kaydı silindi.');
    }
    redirect('/admin/menu.php');
}

$categories = $pdo->query('SELECT * FROM menu_categories ORDER BY name')->fetchAll();
$items = $pdo->query('SELECT m.*,c.name AS category_name FROM menu_items m JOIN menu_categories c ON c.id=m.category_id ORDER BY c.name,m.name')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<section>
    <nav class="admin-nav"><a href="/admin/index.php">Özet</a><a class="active" href="/admin/menu.php">Menü CRUD</a><a href="/admin/tables.php">Masalar CRUD</a><a href="/admin/reservations.php">Rezervasyonlar CRUD</a></nav>
    <h1>Menü Yönetimi</h1>
    <div class="panel">
        <h2>Yeni Ürün</h2>
        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="create">
            <label>Ürün<input name="name" required maxlength="120"></label>
            <label>Kategori<select name="category_id" required><?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select></label>
            <label>Açıklama<textarea name="description" maxlength="500"></textarea></label>
            <label>Fiyat (₺)<input type="number" name="price" min="0" step="0.01" required></label>
            <label><input type="checkbox" name="is_active" checked> Aktif</label>
            <button class="button full">Ekle</button>
        </form>
    </div>
    <div class="table-wrap" style="margin-top:24px">
        <table><thead><tr><th>Ürün</th><th>Kategori</th><th>Fiyat</th><th>Durum</th><th>İşlem</th></tr></thead><tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <form method="post"><td><input name="name" value="<?= e($item['name']) ?>" required></td><td><select name="category_id"><?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)$c['id']===(int)$item['category_id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></td><td><input type="number" name="price" step="0.01" value="<?= e($item['price']) ?>" required></td><td><input type="checkbox" name="is_active" <?= $item['is_active']?'checked':'' ?>></td><td class="actions"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><input type="hidden" name="description" value="<?= e($item['description']) ?>"><button class="button small">Güncelle</button></td></form>
                <form method="post" style="display:inline"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><td><button class="button small danger" data-confirm="Bu menü ürününü silmek istiyor musunuz?">Sil</button></td></form>
            </tr>
        <?php endforeach; ?>
        </tbody></table>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>

