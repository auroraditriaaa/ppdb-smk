<?php
require_once __DIR__ . '/../includes/admin_auth.php';
if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

function admin_header($title)
{
    $currentPage = basename($_SERVER['PHP_SELF'] ?? '');
    ?>
    <!doctype html>
    <html lang="id">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?= e($title) ?> | Admin PPDB</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
      <link href="../assets/css/style.css?v=<?= @filemtime(__DIR__ . '/../assets/css/style.css') ?: '1' ?>" rel="stylesheet">
    </head>
    <body class="admin-body">
      <nav class="navbar admin-nav">
        <div class="container">
          <a class="navbar-brand" href="index.php"><span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span><span class="brand-copy"><strong>Panel Admin</strong><small>PPDB SMK PGRI 2 Ponorogo</small></span></a>
          <div class="d-flex align-items-center gap-3">
            <?php if (!empty($_SESSION['admin_id'])): ?>
              <a class="admin-nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php"><i class="bi bi-people me-1"></i>Pendaftar</a>
              <a class="admin-nav-link <?= $currentPage === 'jurusan.php' ? 'active' : '' ?>" href="jurusan.php"><i class="bi bi-images me-1"></i>Foto Jurusan</a>
            <?php endif; ?>
            <a class="admin-public-link" href="../index.php"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat Situs</a>
            <?php if (!empty($_SESSION['admin_id'])): ?>
              <form action="logout.php" method="post" class="m-0">
                <input type="hidden" name="csrf_token" value="<?= e(admin_csrf_token()) ?>">
                <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Keluar</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      </nav>
      <main class="container admin-main">
    <?php
}

function admin_footer()
{
    ?>
      </main>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    <?php
}
