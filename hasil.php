<?php
$pageTitle = 'Hasil Pendaftaran';
require 'config/koneksi.php';
require 'includes/header.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare('SELECT * FROM pendaftaran WHERE id = :id LIMIT 1');
$stmt->execute(['id'=>$id ?: 0]);
$siswa = $stmt->fetch();
?>
<section class="container py-5">
<?php if (!$siswa): ?>
  <div class="result-card text-center mx-auto">
    <div class="result-icon warning"><i class="bi bi-exclamation-circle"></i></div>
    <h1 class="h3 fw-bold mt-3">Data Tidak Ditemukan</h1>
    <p class="text-secondary">Data pendaftaran tidak tersedia. Silakan kembali ke halaman utama.</p>
    <a href="index.php" class="btn btn-primary rounded-pill px-4">Kembali ke Beranda</a>
  </div>
<?php else: ?>
  <div class="result-card mx-auto">
    <div class="text-center">
      <div class="result-icon"><i class="bi bi-check-lg"></i></div>
      <span class="section-kicker">PENDAFTARAN TERSIMPAN</span>
      <h1 class="h2 fw-bold mt-2">Pendaftaran Berhasil!</h1>
      <p class="text-secondary">Terima kasih. Data pendaftaran telah berhasil disimpan ke database.</p>
    </div>
    <div class="result-number my-4"><span>Nomor Data Pendaftaran</span><strong>PPDB-<?= str_pad((string)$siswa['id'], 5, '0', STR_PAD_LEFT) ?></strong></div>
    <div class="result-details">
      <div><span>Nama Lengkap</span><strong><?= e($siswa['nama_lengkap']) ?></strong></div>
      <div><span>NISN</span><strong><?= e($siswa['nisn']) ?></strong></div>
      <div><span>Jurusan Pilihan</span><strong><?= e($siswa['jurusan']) ?></strong></div>
      <div><span>Asal Sekolah</span><strong><?= e($siswa['asal_sekolah']) ?></strong></div>
      <div><span>Tanggal Pendaftaran</span><strong><?= date('d-m-Y H:i', strtotime($siswa['tanggal_daftar'])) ?></strong></div>
    </div>
    <div class="alert alert-success mt-4 mb-0"><i class="bi bi-database-check me-2"></i>Data calon siswa telah tersimpan di MySQL.</div>
    <div class="text-center mt-4"><a href="index.php" class="btn btn-primary rounded-pill px-4">Kembali ke Beranda</a></div>
  </div>
<?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
