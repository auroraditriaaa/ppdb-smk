<?php
require '../config/koneksi.php';
require_once '../includes/admin_auth.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare('SELECT * FROM pendaftaran WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id ?: 0]);
$student = $stmt->fetch();
if (!$student) {
    http_response_code(404);
    exit('Data pendaftaran tidak ditemukan.');
}

$labels = [
    'nama_lengkap' => 'Nama Lengkap',
    'nisn' => 'NISN',
    'tempat_lahir' => 'Tempat Lahir',
    'tanggal_lahir' => 'Tanggal Lahir',
    'jenis_kelamin' => 'Jenis Kelamin',
    'alamat' => 'Alamat',
    'asal_sekolah' => 'Asal Sekolah',
    'no_hp' => 'Nomor HP',
    'jurusan' => 'Pilihan Jurusan',
    'tanggal_daftar' => 'Tanggal Pendaftaran'
];

require '_layout.php';
admin_header('Detail Pendaftar');
?>
<div class="admin-page-heading">
  <div><span class="section-kicker">INFORMASI PENDAFTAR</span><h1 class="h2 fw-bold mt-2">Detail Calon Siswa</h1><p class="text-secondary mb-0">Data lengkap pendaftar nomor PPDB-<?= str_pad((string)$student['id'], 5, '0', STR_PAD_LEFT) ?>.</p></div>
  <div class="d-flex gap-2"><a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a><a href="edit.php?id=<?= (int)$student['id'] ?>" class="btn btn-primary"><i class="bi bi-pencil-square me-1"></i>Ubah Data</a></div>
</div>
<section class="admin-detail-card">
  <div class="admin-detail-heading"><span class="admin-detail-avatar"><i class="bi bi-person"></i></span><div><h2 class="h5 fw-bold mb-1"><?= e($student['nama_lengkap']) ?></h2><span class="major-tag"><?= e($student['jurusan']) ?></span></div></div>
  <div class="row g-0">
    <?php foreach ($labels as $field => $label): ?>
      <div class="col-md-6 admin-detail-item">
        <span><?= e($label) ?></span>
        <strong><?= $field === 'tanggal_lahir' ? e(date('d-m-Y', strtotime($student[$field]))) : ($field === 'tanggal_daftar' ? e(date('d-m-Y H:i', strtotime($student[$field]))) : nl2br(e($student[$field]))) ?></strong>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php admin_footer(); ?>
