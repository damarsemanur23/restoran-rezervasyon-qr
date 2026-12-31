<?php
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/index.php#reservation');
}
csrfValidate();

$name = postString('customer_name', 100);
$phone = postString('phone', 20);
$email = postString('email', 100);
$date = postString('reservation_date', 10);
$time = postString('reservation_time', 5);
$guestCount = filter_input(INPUT_POST, 'guest_count', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]]);
$tableId = filter_input(INPUT_POST, 'table_id', FILTER_VALIDATE_INT);
$notes = postString('notes', 500);

if ($name === '' || $phone === '' || !preg_match('/^[0-9+() -]{10,20}$/', $phone) || !$guestCount || !$tableId || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !preg_match('/^\d{2}:\d{2}$/', $time)) {
    flash('Lütfen rezervasyon alanlarını doğru biçimde doldurun.', 'error');
    redirect('/index.php#reservation');
}

$table = $pdo->prepare('SELECT capacity, is_available FROM restaurant_tables WHERE id=?');
$table->execute([$tableId]);
$selectedTable = $table->fetch();
if (!$selectedTable || !(bool) $selectedTable['is_available'] || $guestCount > (int) $selectedTable['capacity']) {
    flash('Seçilen masa uygun değil veya kapasitesi yetersiz.', 'error');
    redirect('/index.php#reservation');
}

$collision = $pdo->prepare("SELECT id FROM reservations WHERE table_id=? AND reservation_date=? AND reservation_time=? AND status!='cancelled'");
$collision->execute([$tableId, $date, $time]);
if ($collision->fetch()) {
    flash('Bu masa ve saat için zaten rezervasyon var.', 'error');
    redirect('/index.php#reservation');
}

$stmt = $pdo->prepare('INSERT INTO reservations (table_id,user_id,customer_name,phone,email,reservation_date,reservation_time,guest_count,notes,status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
$stmt->execute([$tableId, currentUser()['id'] ?? null, $name, $phone, $email ?: null, $date, $time, $guestCount, $notes ?: null, 'pending']);
flash('Rezervasyonunuz alındı. Onay bekliyor.');
redirect('/index.php#reservation');

