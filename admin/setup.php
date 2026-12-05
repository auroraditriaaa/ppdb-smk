<?php
require '../config/koneksi.php';
require_once '../includes/admin_auth.php';
require '_layout.php';

$count = (int)$pdo->query('SELECT COUNT(*) FROM admin_users')->fetchColumn();
$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $count === 0) {
    admin_verify_csrf();
    $usernameInput = $_POST['username'] ?? '';
    $passwordInput = $_POST['password'] ?? '';
    $confirmationInput = $_POST['password_confirmation'] ?? '';
    $username = is_string($usernameInput) ? trim($usernameInput) : '';
    $password = is_string($passwordInput) ? $passwordInput : '';
    $confirmation = is_string($confirmationInput) ? $confirmationInput : '';

    if (!preg_match('/^[A-Za-z0-9._-]{4,50}$/', $username)) {
        $errors[] = 'Username harus 4-50 karakter dan hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.';
    }
    if (strlen($password) < 12 || strlen($password) > 72) {
        $errors[] = 'Kata sandi harus 12-72 byte.';
    }
    if ($password !== $confirmation) {
        $errors[] = 'Konfirmasi kata sandi tidak sama.';
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare('INSERT INTO admin_users (username, password_hash) VALUES (:username, :password_hash)');
            $stmt->execute(['username' => $username, 'password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
            header('Location: login.php?created=1');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = 'Username tersebut sudah digunakan.';
            } else {
                throw $e;
            }
        }
    }
}
?>
<?php admin_header('Penyiapan Admin'); ?>
<section class="admin-auth-card">
    <?php if ($count > 0): ?>
      <span class="admin-auth-icon"><i class="bi bi-shield-lock"></i></span>
      <span class="section-kicker">PENYIAPAN ADMIN</span>
      <h1 class="h3 fw-bold mt-2">Akun admin sudah tersedia</h1>
      <p class="text-secondary">Pembuatan admin awal sudah ditutup. Silakan masuk menggunakan akun admin.</p>
      <a href="login.php" class="btn btn-primary px-4">Ke halaman masuk</a>
    <?php else: ?>
      <span class="admin-auth-icon"><i class="bi bi-person-lock"></i></span>
      <span class="section-kicker">PENYIAPAN ADMIN PERTAMA</span>
      <h1 class="h3 fw-bold mt-2">Buat akun administrator</h1>
      <p class="text-secondary">Halaman ini hanya aktif sebelum admin pertama dibuat. Gunakan kata sandi kuat minimal 12 karakter.</p>
      <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
      <form method="post" class="mt-4">
        <input type="hidden" name="csrf_token" value="<?= e(admin_csrf_token()) ?>">
        <div class="mb-3"><label class="form-label" for="username">Username</label><input class="form-control" id="username" name="username" maxlength="50" required autocomplete="username" value="<?= e($username) ?>"></div>
        <div class="mb-3"><label class="form-label" for="password">Kata sandi</label><input class="form-control" type="password" id="password" name="password" minlength="12" maxlength="72" required autocomplete="new-password"></div>
        <div class="mb-4"><label class="form-label" for="password_confirmation">Ulangi kata sandi</label><input class="form-control" type="password" id="password_confirmation" name="password_confirmation" minlength="12" maxlength="72" required autocomplete="new-password"></div>
        <button class="btn btn-primary w-100" type="submit">Buat Akun Admin</button>
      </form>
    <?php endif; ?>
</section>
<?php admin_footer(); ?>
