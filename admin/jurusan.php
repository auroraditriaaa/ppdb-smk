<?php
require_once '../includes/admin_auth.php';
require_admin();
$jurusanOptions = require '../includes/jurusan.php';
require_once '../includes/jurusan_foto.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_verify_csrf();
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $kode = is_string($_POST['kode'] ?? null) ? trim($_POST['kode']) : '';

    if (!array_key_exists($kode, $jurusanOptions)) {
        $_SESSION['admin_error'] = 'Jurusan tidak ditemukan.';
        header('Location: jurusan.php');
        exit;
    }

    if ($action === 'upload') {
        [$ok, $message] = jurusan_foto_save($kode, $_FILES['foto'] ?? null);
        if ($ok) {
            $_SESSION['admin_notice'] = $jurusanOptions[$kode]['name'] . ' (' . $kode . '): ' . $message;
        } else {
            $_SESSION['admin_error'] = $jurusanOptions[$kode]['name'] . ' (' . $kode . '): ' . $message;
        }
    } elseif ($action === 'delete') {
        if (jurusan_foto_delete($kode)) {
            $_SESSION['admin_notice'] = 'Foto jurusan ' . $jurusanOptions[$kode]['name'] . ' (' . $kode . ') berhasil dihapus.';
        } else {
            $_SESSION['admin_error'] = 'Foto jurusan tidak ditemukan atau gagal dihapus.';
        }
    } else {
        $_SESSION['admin_error'] = 'Aksi tidak dikenal.';
    }

    header('Location: jurusan.php');
    exit;
}

$totalWithPhoto = 0;
$jurusanPhotos = [];
foreach ($jurusanOptions as $kode => $jurusan) {
    $url = jurusan_foto_url($kode, '../');
    $jurusanPhotos[$kode] = $url;
    if ($url !== null) {
        $totalWithPhoto++;
    }
}

require '_layout.php';
admin_header('Foto Jurusan');
?>
<div class="admin-page-heading">
  <div>
    <span class="section-kicker">KELOLA JURUSAN</span>
    <h1 class="h2 fw-bold mt-2">Foto Setiap Jurusan</h1>
    <p class="text-secondary mb-0">Tambahkan atau ubah foto untuk setiap kompetensi keahlian. Format yang didukung: JPG, PNG, atau WEBP (maks. 2 MB).</p>
  </div>
  <div class="d-flex align-items-center gap-2">
    <span class="admin-user"><i class="bi bi-images me-2"></i><?= $totalWithPhoto ?> / <?= count($jurusanOptions) ?> foto terpasang</span>
    <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Dashboard</a>
  </div>
</div>

<?php if (!empty($_SESSION['admin_notice'])): ?>
  <div class="alert alert-success"><?= e($_SESSION['admin_notice']) ?></div>
  <?php unset($_SESSION['admin_notice']); ?>
<?php endif; ?>
<?php if (!empty($_SESSION['admin_error'])): ?>
  <div class="alert alert-danger"><?= e($_SESSION['admin_error']) ?></div>
  <?php unset($_SESSION['admin_error']); ?>
<?php endif; ?>

<div class="row g-3">
  <?php foreach ($jurusanOptions as $kode => $jurusan): ?>
    <?php $photoUrl = $jurusanPhotos[$kode]; ?>
    <div class="col-md-6 col-lg-4">
      <article class="admin-jurusan-card h-100">
        <div class="admin-jurusan-preview">
          <img
            src="<?= $photoUrl !== null ? e($photoUrl) : '' ?>"
            alt="Foto <?= e($jurusan['name']) ?>"
            class="admin-jurusan-img"
            data-preview-img="<?= e($kode) ?>"
            <?= $photoUrl !== null ? '' : 'hidden' ?>
          >
          <div class="admin-jurusan-fallback" data-preview-fallback="<?= e($kode) ?>" <?= $photoUrl !== null ? 'hidden' : '' ?>>
            <svg class="major-logo" role="img" aria-label="Logo <?= e($jurusan['name']) ?>" viewBox="0 0 100 100">
              <use href="../assets/images/jurusan-logos.svg#logo-<?= e(strtolower($kode)) ?>"></use>
            </svg>
          </div>
          <span class="admin-photo-badge <?= $photoUrl !== null ? 'has-photo' : '' ?>" data-preview-badge="<?= e($kode) ?>">
            <i class="bi <?= $photoUrl !== null ? 'bi-check-circle-fill' : 'bi-image' ?> me-1"></i>
            <?= $photoUrl !== null ? 'Foto terpasang' : 'Logo bawaan' ?>
          </span>
        </div>

        <div class="admin-jurusan-body">
          <div class="mb-2"><span class="major-short"><?= e($kode) ?></span></div>
          <h2 class="h5 fw-bold mb-1"><?= e($jurusan['name']) ?></h2>
          <p class="small text-secondary mb-3"><?= e($jurusan['description']) ?></p>

          <form method="post" enctype="multipart/form-data" class="mt-auto">
            <input type="hidden" name="csrf_token" value="<?= e(admin_csrf_token()) ?>">
            <input type="hidden" name="action" value="upload">
            <input type="hidden" name="kode" value="<?= e($kode) ?>">
            <label class="form-label small mb-1" for="foto-<?= e($kode) ?>">
              <?= $photoUrl !== null ? 'Ganti foto jurusan' : 'Tambah foto jurusan' ?>
            </label>
            <input
              class="form-control form-control-sm mb-2 js-jurusan-file"
              type="file"
              id="foto-<?= e($kode) ?>"
              name="foto"
              accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
              data-kode="<?= e($kode) ?>"
              required
            >
            <div class="d-flex gap-2">
              <button class="btn btn-primary btn-sm flex-grow-1" type="submit">
                <i class="bi bi-upload me-1"></i><?= $photoUrl !== null ? 'Simpan Foto Baru' : 'Unggah Foto' ?>
              </button>
            </div>
          </form>

          <?php if ($photoUrl !== null): ?>
            <form method="post" class="mt-2" onsubmit="return confirm('Hapus foto untuk jurusan <?= e($jurusan['name']) ?>?');">
              <input type="hidden" name="csrf_token" value="<?= e(admin_csrf_token()) ?>">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="kode" value="<?= e($kode) ?>">
              <button class="btn btn-outline-danger btn-sm w-100" type="submit">
                <i class="bi bi-trash me-1"></i>Hapus Foto
              </button>
            </form>
          <?php endif; ?>
        </div>
      </article>
    </div>
  <?php endforeach; ?>
</div>

<script>
document.querySelectorAll('.js-jurusan-file').forEach(function (input) {
  input.addEventListener('change', function () {
    const file = input.files && input.files[0];
    const kode = input.dataset.kode;
    const img = document.querySelector('[data-preview-img="' + kode + '"]');
    const fallback = document.querySelector('[data-preview-fallback="' + kode + '"]');
    const badge = document.querySelector('[data-preview-badge="' + kode + '"]');
    if (!file || !img || !fallback) return;

    const reader = new FileReader();
    reader.onload = function (event) {
      img.src = event.target.result;
      img.hidden = false;
      fallback.hidden = true;
      if (badge) {
        badge.classList.add('has-photo');
        badge.innerHTML = '<i class="bi bi-eye-fill me-1"></i>Pratinjau foto baru';
      }
    };
    reader.readAsDataURL(file);
  });
});
</script>
<?php admin_footer(); ?>
