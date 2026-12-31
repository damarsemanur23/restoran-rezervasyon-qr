<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (currentUser()) redirect('/index.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfValidate();
    $name = postString('name', 100);
    $email = mb_strtolower(postString('email', 150));
    $password = (string) ($_POST['password'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        flash('Ad, geçerli e-posta ve en az 8 karakterlik şifre girin.', 'error');
        redirect('/register.php');
    }
    $exists = $pdo->prepare('SELECT id FROM users WHERE email=?');
    $exists->execute([$email]);
    if ($exists->fetch()) {
        flash('Bu e-posta adresi zaten kayıtlı.', 'error');
        redirect('/register.php');
    }
    $stmt = $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
    $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'user']);
    flash('Kayıt başarılı. Giriş yapabilirsiniz.');
    redirect('/login.php');
}
require __DIR__ . '/includes/header.php';
?>
<section class="auth-card panel">
    <h1>Kayıt Ol</h1>
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <label class="full">Ad Soyad<input name="name" required maxlength="100"></label>
        <label class="full">E-posta<input type="email" name="email" required maxlength="150"></label>
        <label class="full">Şifre (en az 8 karakter)<input type="password" name="password" required minlength="8"></label>
        <button class="button full">Hesap Oluştur</button>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

