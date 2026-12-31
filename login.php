<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (currentUser()) redirect('/index.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfValidate();
    $email = mb_strtolower(postString('email', 150));
    $password = (string) ($_POST['password'] ?? '');
    $stmt = $pdo->prepare('SELECT id,name,email,password,role FROM users WHERE email=?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($password, $user['password'])) {
        flash('E-posta veya şifre hatalı.', 'error');
        redirect('/login.php');
    }
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => (int) $user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']];
    redirect($user['role'] === 'admin' ? '/admin/index.php' : '/index.php');
}
require __DIR__ . '/includes/header.php';
?>
<section class="auth-card panel">
    <h1>Giriş Yap</h1>
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <label class="full">E-posta<input type="email" name="email" required></label>
        <label class="full">Şifre<input type="password" name="password" required></label>
        <button class="button full">Giriş Yap</button>
    </form>
    <p>Hesabınız yok mu? <a href="/register.php">Kayıt olun</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

