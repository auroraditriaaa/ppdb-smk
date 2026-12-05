<?php
$pageTitle = 'Formulir Pendaftaran';
$jurusanOptions = require 'includes/jurusan.php';
require_once 'includes/jurusan_foto.php';
require 'config/koneksi.php';
require 'includes/header.php';
$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$queryJurusan = is_string($_GET['jurusan'] ?? null) ? trim($_GET['jurusan']) : '';
$selectedJurusan = is_string($old['jurusan'] ?? null)
    ? ($old['jurusan'] ?? '')
    : (isset($jurusanOptions[$queryJurusan]) ? $queryJurusan : '');
$selectedLogo = isset($jurusanOptions[$selectedJurusan]) ? 'logo-' . strtolower($selectedJurusan) : '';
$selectedPhoto = isset($jurusanOptions[$selectedJurusan]) ? jurusan_foto_url($selectedJurusan) : null;
unset($_SESSION['form_errors'], $_SESSION['old']);
function old($key, $old) { return e($old[$key] ?? ''); }
?>
<section class="page-heading">
  <div class="container py-4 py-lg-5">
    <nav aria-label="breadcrumb" class="breadcrumb-wrap"><a href="index.php">Beranda</a><i class="bi bi-chevron-right"></i><span>Pendaftaran</span></nav>
    <div class="registration-heading">
      <div>
        <span class="section-kicker">FORMULIR PPDB</span>
        <h1 class="fw-bold mt-2 mb-2">Pendaftaran Siswa Baru</h1>
        <p class="text-secondary mb-0">Lengkapi data dengan benar. Kolom bertanda * wajib diisi.</p>
      </div>
      <div class="registration-progress" aria-label="Langkah pendaftaran">
        <span class="active"><b>1</b> Isi Data</span>
        <i></i>
        <span><b>2</b> Konfirmasi</span>
        <i></i>
        <span><b>3</b> Selesai</span>
      </div>
    </div>
  </div>
</section>
<section class="container pb-5">
  <?php if ($errors): ?>
    <div class="alert alert-danger"><strong>Periksa kembali data berikut:</strong><ul class="mb-0 mt-2"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <form id="formPendaftaran" action="proses.php" method="POST" class="form-card needs-validation" novalidate>
    <div class="form-section-title"><span>01</span><div><h2 class="h5 fw-bold mb-1">Identitas Calon Siswa</h2><p class="small text-secondary mb-0">Masukkan identitas sesuai dokumen resmi.</p></div></div>
    <div class="row g-3">
      <div class="col-md-6">
        <label for="nama_lengkap" class="form-label">Nama Lengkap *</label>
        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" maxlength="100" required value="<?= old('nama_lengkap',$old) ?>" placeholder="Nama lengkap calon siswa">
        <div class="form-text" id="namaFeedback">Isi nama lengkap sesuai identitas.</div>
      </div>
      <div class="col-md-6">
        <label for="nisn" class="form-label">NISN *</label>
        <input type="text" inputmode="numeric" class="form-control" id="nisn" name="nisn" maxlength="10" pattern="[0-9]{10}" required value="<?= old('nisn',$old) ?>" placeholder="10 digit NISN">
        <div class="form-text" id="nisnFeedback">NISN harus tepat 10 digit angka.</div>
      </div>
      <div class="col-md-6">
        <label for="tempat_lahir" class="form-label">Tempat Lahir *</label>
        <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" maxlength="50" required value="<?= old('tempat_lahir',$old) ?>">
      </div>
      <div class="col-md-6">
        <label for="tanggal_lahir" class="form-label">Tanggal Lahir *</label>
        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required value="<?= old('tanggal_lahir',$old) ?>" max="<?= date('Y-m-d') ?>">
      </div>
      <div class="col-12">
        <label class="form-label d-block">Jenis Kelamin *</label>
        <div class="d-flex flex-wrap gap-4">
          <div class="form-check"><input class="form-check-input" type="radio" name="jenis_kelamin" id="lk" value="Laki-laki" required <?= (($old['jenis_kelamin'] ?? '')==='Laki-laki')?'checked':'' ?>><label class="form-check-label" for="lk">Laki-laki</label></div>
          <div class="form-check"><input class="form-check-input" type="radio" name="jenis_kelamin" id="pr" value="Perempuan" required <?= (($old['jenis_kelamin'] ?? '')==='Perempuan')?'checked':'' ?>><label class="form-check-label" for="pr">Perempuan</label></div>
        </div>
      </div>
      <div class="col-12">
        <label for="alamat" class="form-label">Alamat *</label>
        <textarea class="form-control" id="alamat" name="alamat" rows="3" required placeholder="Alamat lengkap"><?= old('alamat',$old) ?></textarea>
      </div>
    </div>
    <hr class="my-4">
    <div class="form-section-title"><span>02</span><div><h2 class="h5 fw-bold mb-1">Informasi Sekolah dan Kontak</h2><p class="small text-secondary mb-0">Lengkapi asal sekolah dan nomor yang dapat dihubungi.</p></div></div>
    <div class="row g-3">
      <div class="col-md-6">
        <label for="asal_sekolah" class="form-label">Asal Sekolah *</label>
        <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" maxlength="100" required value="<?= old('asal_sekolah',$old) ?>" placeholder="Contoh: SMP Negeri ...">
      </div>
      <div class="col-md-6">
        <label for="no_hp" class="form-label">Nomor HP *</label>
        <input type="tel" inputmode="numeric" class="form-control" id="no_hp" name="no_hp" maxlength="15" pattern="[0-9]{10,15}" required value="<?= old('no_hp',$old) ?>" placeholder="Contoh: 081234567890">
        <div class="form-text">Masukkan 10–15 digit angka tanpa spasi.</div>
      </div>
      <div class="col-md-6">
        <label for="jurusan" class="form-label">Pilihan Jurusan *</label>
        <select class="form-select" id="jurusan" name="jurusan" required>
          <option value="">-- Pilih Jurusan --</option>
          <?php foreach ($jurusanOptions as $kode => $jurusan): ?>
            <?php $photoUrl = jurusan_foto_url($kode); ?>
            <option value="<?= e($kode) ?>" data-logo="logo-<?= e(strtolower($kode)) ?>" data-photo="<?= e($photoUrl ?? '') ?>" data-major-name="<?= e($jurusan['name']) ?>" <?= $selectedJurusan === $kode ? 'selected' : '' ?>><?= e($jurusan['name']) ?> (<?= e($kode) ?>)</option>
          <?php endforeach; ?>
        </select>
        <div class="form-text" id="jurusanFeedback">Pilih salah satu jurusan.</div>
        <div class="major-selection-preview mt-3" id="jurusanLogoPreview" aria-live="polite">
          <img id="jurusanPhoto" class="major-preview-photo" src="<?= $selectedPhoto ? e($selectedPhoto) : '' ?>" alt="<?= $selectedPhoto ? e('Foto ' . ($jurusanOptions[$selectedJurusan]['name'] ?? '')) : 'Foto jurusan terpilih' ?>" <?= $selectedPhoto ? '' : 'hidden' ?>>
          <svg id="jurusanLogo" class="major-logo" role="img" aria-label="Logo jurusan terpilih" viewBox="0 0 100 100" <?= ($selectedLogo && !$selectedPhoto) ? '' : 'hidden' ?>>
            <?php if ($selectedLogo): ?><use id="jurusanLogoSymbol" href="assets/images/jurusan-logos.svg#<?= e($selectedLogo) ?>"></use><?php else: ?><use id="jurusanLogoSymbol"></use><?php endif; ?>
          </svg>
          <div class="major-logo-copy" id="jurusanLogoCopy" <?= $selectedLogo ? '' : 'hidden' ?>>
            <strong id="jurusanLogoCode"><?= e($selectedJurusan) ?></strong>
            <span id="jurusanLogoName"><?= e($jurusanOptions[$selectedJurusan]['name'] ?? '') ?></span>
          </div>
          <div class="major-logo-empty" id="jurusanLogoEmpty" <?= $selectedLogo ? 'hidden' : '' ?>>
            <i class="bi bi-mortarboard"></i><span>Pilih jurusan untuk melihat foto atau logonya.</span>
          </div>
        </div>
      </div>
    </div>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">
      <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
      <button type="submit" class="btn btn-primary rounded-pill px-4">Periksa & Konfirmasi <i class="bi bi-arrow-right ms-1"></i></button>
    </div>
  </form>
</section>

<div class="modal fade" id="modalKonfirmasi" tabindex="-1" aria-labelledby="modalKonfirmasiLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 rounded-4">
      <div class="modal-header border-0 px-4 pt-4">
        <div><span class="section-kicker">LANGKAH TERAKHIR</span><h5 class="modal-title fw-bold mt-1" id="modalKonfirmasiLabel">Periksa Data Pendaftaran</h5></div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body px-4"><p class="text-secondary">Pastikan seluruh data di bawah ini sudah benar sebelum dikirim.</p><div id="ringkasanData" class="summary-grid"></div></div>
      <div class="modal-footer border-0 px-4 pb-4">
        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Perbaiki Data</button>
        <button type="button" id="btnKirim" class="btn btn-primary rounded-pill px-4">Ya, Kirim Pendaftaran</button>
      </div>
    </div>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
