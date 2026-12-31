<?php
require_once __DIR__ . '/../includes/bootstrap.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfValidate();
    $action = postString('action', 20);
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($action === 'status' && $id) {
        $status = postString('status', 20);
        if (!in_array($status, ['pending','confirmed','cancelled','completed'], true)) { flash('Geçersiz durum.', 'error'); redirect('/admin/reservations.php'); }
        $pdo->prepare('UPDATE reservations SET status=? WHERE id=?')->execute([$status,$id]);
        flash('Rezervasyon durumu güncellendi.');
    } elseif ($action === 'delete' && $id) {
        $pdo->prepare('DELETE FROM reservations WHERE id=?')->execute([$id]);
        flash('Rezervasyon silindi.');
    }
    redirect('/admin/reservations.php');
}
$statusFilter = trim((string) ($_GET['status_filter'] ?? ''));
$sql = 'SELECT r.*,t.table_number FROM reservations r JOIN restaurant_tables t ON t.id=r.table_id';
$params = [];
if (in_array($statusFilter, ['pending','confirmed','cancelled','completed'], true)) { $sql .= ' WHERE r.status=?'; $params[]=$statusFilter; }
$sql .= ' ORDER BY r.reservation_date DESC,r.reservation_time DESC';
$stmt=$pdo->prepare($sql);$stmt->execute($params);$reservations=$stmt->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<section>
    <nav class="admin-nav"><a href="/admin/index.php">Özet</a><a href="/admin/menu.php">Menü CRUD</a><a href="/admin/tables.php">Masalar CRUD</a><a class="active" href="/admin/reservations.php">Rezervasyonlar CRUD</a></nav>
    <h1>Rezervasyon Yönetimi</h1>
    <form method="get" class="toolbar"><select name="status_filter"><option value="">Tüm durumlar</option><?php foreach(['pending'=>'Bekliyor','confirmed'=>'Onaylandı','cancelled'=>'İptal','completed'=>'Tamamlandı'] as $k=>$v): ?><option value="<?= $k ?>" <?= $statusFilter==$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select><button class="button">Filtrele</button></form>
    <div class="table-wrap"><table><thead><tr><th>Müşteri</th><th>Masa</th><th>Tarih/Saat</th><th>Kişi</th><th>Telefon</th><th>Durum</th><th>İşlem</th></tr></thead><tbody>
    <?php foreach ($reservations as $r): ?><tr><td><?= e($r['customer_name']) ?><br><small><?= e($r['email']) ?></small></td><td><?= e($r['table_number']) ?></td><td><?= e($r['reservation_date']) ?> <?= e($r['reservation_time']) ?></td><td><?= (int)$r['guest_count'] ?></td><td><?= e($r['phone']) ?></td>
    <td><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><select name="status" onchange="this.form.submit()"><?php foreach(['pending'=>'Bekliyor','confirmed'=>'Onaylandı','cancelled'=>'İptal','completed'=>'Tamamlandı'] as $k=>$v): ?><option value="<?= $k ?>" <?= $r['status']===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></form></td>
    <td><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="button small danger" data-confirm="Rezervasyon silinsin mi?">Sil</button></form></td></tr><?php endforeach; ?>
    </tbody></table></div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>

