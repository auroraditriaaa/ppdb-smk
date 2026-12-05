<?php
require '../config/koneksi.php';
require_once '../includes/admin_auth.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_verify_csrf();
    $usernameInput = $_POST['username'] ?? '';
    $passwordInput = $_POST['password'] ?? '';
    $username = is_string($usernameInput) ? trim($usernameInput) : '';
    $password = is_string($passwordInput) ? $passwordInput : '';
    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admin_users WHERE username = :username LIMIT 1');
    $stmt->execute(['username' => $username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        unset($_SESSION['admin_csrf_token']);
        header('Location: index.php');
        exit;
    }
    $error = 'Username atau kata sandi tidak sesuai.';
}

require '_layout.php';
admin_header('Masuk Admin');
?>
<section class="admin-auth-card">
  <span class="admin-auth-icon"><i class="bi bi-shield-lock"></i></span>
  <span class="section-kicker">AREA ADMINISTRATOR</span>
  <h1 class="h3 fw-bold mt-2">Masuk ke panel</h1>
  <p class="text-secondary">Kelola data pendaftaran dengan akun admin.</p>
  <?php if (isset($_GET['created'])): ?><div class="alert alert-success">Akun admin berhasil dibuat. Silakan masuk.</div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="mt-4">
    <input type="hidden" name="csrf_token" value="<?= e(admin_csrf_token()) ?>">
    <div class="mb-3"><label class="form-label" for="username">Username</label><input class="form-control" id="username" name="username" required autocomplete="username" autofocus></div>
    <div class="mb-4"><label class="form-label" for="password">Kata sandi</label><input class="form-control" type="password" id="password" name="password" required autocomplete="current-password"></div>
    <button class="btn btn-primary w-100" type="submit">Masuk</button>
  </form>
  <a class="admin-back-link" href="../index.php"><i class="bi bi-arrow-left me-1"></i>Kembali ke situs</a>
</section>
<?php admin_footer(); ?>
