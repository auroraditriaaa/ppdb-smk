<?php
require '../config/koneksi.php';
$jurusanOptions = require '../includes/jurusan.php';
require_once '../includes/jurusan_foto.php';
require_once '../includes/admin_auth.php';
require_admin();
require '_layout.php';

$searchInput = $_GET['q'] ?? '';
$search = is_string($searchInput) ? trim($searchInput) : '';
$where = '';
$params = [];
if ($search !== '') {
    $where = ' WHERE nama_lengkap LIKE :q1 OR nisn LIKE :q2 OR asal_sekolah LIKE :q3 OR jurusan LIKE :q4';
    $like = '%' . $search . '%';
    $params = ['q1' => $like, 'q2' => $like, 'q3' => $like, 'q4' => $like];
}
$total = (int)$pdo->query('SELECT COUNT(*) FROM pendaftaran')->fetchColumn();
$jurusanCounts = array_fill_keys(array_keys($jurusanOptions), 0);
$counts = $pdo->query('SELECT jurusan, COUNT(*) AS total FROM pendaftaran GROUP BY jurusan')->fetchAll();
foreach ($counts as $count) {
    if (array_key_exists($count['jurusan'], $jurusanCounts)) {
        $jurusanCounts[$count['jurusan']] = (int)$count['total'];
    }
}
$stmt = $pdo->prepare('SELECT id, nama_lengkap, nisn, asal_sekolah, no_hp, jurusan, tanggal_daftar FROM pendaftaran' . $where . ' ORDER BY tanggal_daftar DESC, id DESC');
$stmt->execute($params);
$rows = $stmt->fetchAll();

admin_header('Data Pendaftaran');
?>
<div class="admin-page-heading">
  <div><span class="section-kicker">DASHBOARD ADMIN</span><h1 class="h2 fw-bold mt-2">Data Pendaftaran</h1><p class="text-secondary mb-0">Lihat, cari, dan kelola pendaftar PPDB.</p></div>
  <div class="d-flex align-items-center gap-2">
    <a href="jurusan.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-images me-1"></i>Kelola Foto Jurusan</a>
    <span class="admin-user"><i class="bi bi-person-circle me-2"></i><?= e($_SESSION['admin_username']) ?></span>
  </div>
</div>
<?php if (!empty($_SESSION['admin_notice'])): ?><div class="alert alert-success"><?= e($_SESSION['admin_notice']) ?></div><?php unset($_SESSION['admin_notice']); endif; ?>
<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="admin-stat"><span class="admin-stat-icon"><i class="bi bi-people"></i></span><div><small>Total Pendaftar</small><strong><?= $total ?></strong></div></div></div>
  <?php foreach ($jurusanOptions as $kode => $jurusan): ?>
    <?php $photoUrl = jurusan_foto_url($kode, '../'); ?>
    <div class="col-md-4"><div class="admin-stat"><span class="admin-stat-icon <?= $photoUrl !== null ? 'has-photo' : '' ?>"><?php if ($photoUrl !== null): ?><img class="admin-major-thumb" src="<?= e($photoUrl) ?>" alt="Foto <?= e($jurusan['name']) ?>"><?php else: ?><svg class="admin-major-logo" role="img" aria-label="Logo <?= e($jurusan['name']) ?>" viewBox="0 0 100 100"><use href="../assets/images/jurusan-logos.svg#logo-<?= e(strtolower($kode)) ?>"></use></svg><?php endif; ?></span><div><small><?= e($kode) ?> · <?= e($jurusan['name']) ?></small><strong><?= $jurusanCounts[$kode] ?></strong></div></div></div>
  <?php endforeach; ?>
</div>
<section class="admin-table-card">
  <div class="admin-table-heading">
    <div><h2 class="h5 fw-bold mb-1">Daftar Calon Siswa</h2><p class="small text-secondary mb-0"><?= count($rows) ?> data ditampilkan</p></div>
    <form method="get" class="admin-search"><label class="visually-hidden" for="search">Cari pendaftar</label><i class="bi bi-search"></i><input id="search" name="q" value="<?= e($search) ?>" placeholder="Cari nama, NISN, sekolah..."><button type="submit">Cari</button></form>
  </div>
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr><th>Calon Siswa</th><th>NISN</th><th>Asal Sekolah</th><th>Jurusan</th><th>Tanggal Daftar</th><th class="text-end">Kelola</th></tr></thead>
      <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="6" class="text-center py-5 text-secondary"><?= $search ? 'Tidak ditemukan data yang cocok.' : 'Belum ada pendaftar.' ?></td></tr>
      <?php else: foreach ($rows as $row): ?>
        <tr>
          <td><strong><?= e($row['nama_lengkap']) ?></strong><small class="d-block text-secondary"><?= e($row['no_hp']) ?></small></td>
          <td><?= e($row['nisn']) ?></td>
          <td><?= e($row['asal_sekolah']) ?></td>
          <td><span class="major-tag"><?= e($row['jurusan']) ?></span></td>
          <td><?= e(date('d-m-Y', strtotime($row['tanggal_daftar']))) ?></td>
          <td class="text-end text-nowrap">
            <a class="btn btn-sm btn-outline-secondary" href="detail.php?id=<?= (int)$row['id'] ?>" aria-label="Lihat data <?= e($row['nama_lengkap']) ?>"><i class="bi bi-eye"></i></a>
            <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?= (int)$row['id'] ?>" aria-label="Ubah data <?= e($row['nama_lengkap']) ?>"><i class="bi bi-pencil-square"></i></a>
            <form method="post" action="delete.php" class="d-inline" onsubmit="return confirm('Hapus data pendaftar ini? Tindakan ini tidak dapat dibatalkan.');">
              <input type="hidden" name="csrf_token" value="<?= e(admin_csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
              <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Hapus data <?= e($row['nama_lengkap']) ?>"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php admin_footer(); ?>
