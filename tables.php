<?php
require_once __DIR__ . '/../includes/bootstrap.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfValidate();
    $action = postString('action', 20);
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($action === 'create' || $action === 'update') {
        $number = postString('table_number', 20);
        $capacity = filter_input(INPUT_POST, 'capacity', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]]);
        $available = isset($_POST['is_available']) ? 1 : 0;
        if ($number === '' || !$capacity) { flash('Masa bilgilerini kontrol edin.', 'error'); redirect('/admin/tables.php'); }
        if ($action === 'create') {
            $pdo->prepare('INSERT INTO restaurant_tables (table_number,capacity,is_available) VALUES (?,?,?)')->execute([$number,$capacity,$available]);
        } else {
            $pdo->prepare('UPDATE restaurant_tables SET table_number=?,capacity=?,is_available=? WHERE id=?')->execute([$number,$capacity,$available,$id]);
        }
        flash('Masa kaydı güncellendi.');
    } elseif ($action === 'delete' && $id) {
        $pdo->prepare('DELETE FROM restaurant_tables WHERE id=?')->execute([$id]);
        flash('Masa silindi.');
    }
    redirect('/admin/tables.php');
}
$tables = $pdo->query('SELECT * FROM restaurant_tables ORDER BY table_number')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<section>
    <nav class="admin-nav"><a href="/admin/index.php">Özet</a><a href="/admin/menu.php">Menü CRUD</a><a class="active" href="/admin/tables.php">Masalar CRUD</a><a href="/admin/reservations.php">Rezervasyonlar CRUD</a></nav>
    <h1>Masa Yönetimi</h1>
    <div class="panel"><form method="post" class="form-grid"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="create"><label>Masa No<input name="table_number" required maxlength="20"></label><label>Kapasite<input type="number" name="capacity" min="1" max="20" required></label><label><input type="checkbox" name="is_available" checked> Kullanılabilir</label><button class="button full">Masa Ekle</button></form></div>
    <div class="table-wrap" style="margin-top:24px"><table><thead><tr><th>Masa</th><th>Kapasite</th><th>Durum</th><th>İşlem</th></tr></thead><tbody>
    <?php foreach ($tables as $table): ?><tr>
        <form method="post"><td><input name="table_number" value="<?= e($table['table_number']) ?>" required></td><td><input type="number" name="capacity" min="1" max="20" value="<?= (int)$table['capacity'] ?>" required></td><td><input type="checkbox" name="is_available" <?= $table['is_available']?'checked':'' ?>></td><td class="actions"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= (int)$table['id'] ?>"><button class="button small">Güncelle</button></td></form>
        <form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$table['id'] ?>"><td><button class="button small danger" data-confirm="Masa silinsin mi?">Sil</button></td></form>
    </tr><?php endforeach; ?>
    </tbody></table></div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>

