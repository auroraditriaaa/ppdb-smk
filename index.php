<?php
$pageTitle = 'Beranda';
$jurusanOptions = require 'includes/jurusan.php';
require_once 'includes/jurusan_foto.php';
require 'includes/header.php';
?>
<section class="hero-section hero-cover">
  <div class="container py-5">
    <div class="row g-4 align-items-center">
      <div class="col-lg-7">
        <div class="hero-copy">
          <span class="eyebrow"><i class="bi bi-stars me-2"></i>PENERIMAAN PESERTA DIDIK BARU</span>
          <h1 class="display-4 fw-bold mt-3">Mulai langkah hebatmu <span class="text-accent">dari sini.</span></h1>
          <p class="lead mt-3">Selamat datang di portal PPDB SMK PGRI 2 Ponorogo. Temukan jurusan pilihanmu dan daftarkan diri dengan proses yang mudah.</p>
          <div class="d-flex flex-wrap gap-2 mt-4">
            <a href="daftar.php" class="btn btn-coral btn-lg rounded-pill px-4">Mulai Pendaftaran <i class="bi bi-arrow-up-right ms-2"></i></a>
            <a href="#jurusan-list" class="btn btn-hero-ghost btn-lg rounded-pill px-4">Lihat Jurusan <i class="bi bi-grid ms-2"></i></a>
          </div>
          <div class="hero-trust mt-4">
            <span><i class="bi bi-shield-check me-2"></i>Data pendaftar terlindungi</span>
            <span><i class="bi bi-phone me-2"></i>Nyaman di semua perangkat</span>
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="hero-flow-card" id="alur">
          <div class="flow-card-head">
            <div>
              <span class="flow-kicker"><span class="live-dot"></span> ALUR PENDAFTARAN</span>
              <h2 class="h4 fw-bold mt-2 mb-1">Tiga langkah menuju sekolah impian</h2>
              <p class="mb-0">Ikuti proses berikut sampai pendaftaran berhasil.</p>
            </div>
          </div>
          <div class="flow-step-list">
            <div class="flow-step-item">
              <div class="flow-step-icon"><i class="bi bi-person-vcard"></i></div>
              <div class="flow-step-copy">
                <div class="flow-step-title"><span>01</span><h3>Isi Data Diri</h3></div>
                <p>Lengkapi identitas, informasi sekolah asal, dan kontak yang aktif.</p>
              </div>
            </div>
            <div class="flow-step-item">
              <div class="flow-step-icon is-red"><i class="bi bi-clipboard-check"></i></div>
              <div class="flow-step-copy">
                <div class="flow-step-title"><span>02</span><h3>Periksa &amp; Konfirmasi</h3></div>
                <p>Periksa kembali ringkasan data agar tidak ada kesalahan.</p>
              </div>
            </div>
            <div class="flow-step-item">
              <div class="flow-step-icon"><i class="bi bi-patch-check"></i></div>
              <div class="flow-step-copy">
                <div class="flow-step-title"><span>03</span><h3>Kirim Pendaftaran</h3></div>
                <p>Kirim formulir dan simpan bukti pendaftaran yang ditampilkan.</p>
              </div>
            </div>
          </div>
          <div class="flow-card-foot">
            <span class="flow-foot-pill"><i class="bi bi-clock-history me-2"></i>Praktis dan mudah diikuti</span>
            <a href="daftar.php" class="flow-foot-link">Isi Formulir <i class="bi bi-arrow-right ms-1"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="container py-5" id="jurusan-list">
  <div class="bento-panel">
    <div class="d-flex justify-content-between align-items-start gap-3">
      <div><span class="section-kicker">PILIHAN KOMPETENSI</span><h2 class="h3 fw-bold mt-2">Kembangkan kemampuanmu</h2><p class="text-secondary mb-0">Pilih jurusan yang sesuai dengan minat dan cita-citamu.</p></div>
      <div class="bento-badge"><i class="bi bi-bookmark-star-fill"></i></div>
    </div>
    <div class="row g-3 mt-1">
      <?php foreach ($jurusanOptions as $kode => $jurusan): ?>
        <?php $photoUrl = jurusan_foto_url($kode); ?>
        <div class="col-sm-6 col-lg-4">
          <div class="major-card h-100">
            <div class="major-logo-frame <?= $photoUrl !== null ? 'has-photo' : '' ?>">
              <?php if ($photoUrl !== null): ?>
                <img src="<?= e($photoUrl) ?>" alt="Foto <?= e($jurusan['name']) ?>" class="major-photo">
              <?php else: ?>
                <svg class="major-logo" role="img" aria-label="Logo <?= e($jurusan['name']) ?>" viewBox="0 0 100 100">
                  <use href="assets/images/jurusan-logos.svg#logo-<?= e(strtolower($kode)) ?>"></use>
                </svg>
              <?php endif; ?>
            </div>
            <div class="major-meta-row">
              <span class="major-short"><?= e($kode) ?></span>
              <a class="major-action-link" href="daftar.php?jurusan=<?= e(urlencode($kode)) ?>">Pilih jurusan <i class="bi bi-arrow-right"></i></a>
            </div>
            <h3 class="h5 fw-bold"><?= e($jurusan['name']) ?></h3>
            <p class="text-secondary mb-0"><?= e($jurusan['description']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="bento-panel document-panel mt-3">
    <div class="row g-3 align-items-start">
      <div class="col-lg-4">
        <span class="section-kicker">PERSIAPAN PENDAFTARAN</span><h2 class="h3 fw-bold mt-2">Siapkan informasi berikut</h2><p class="text-secondary mb-0">Pastikan data yang akan diisikan sudah tersedia.</p>
      </div>
      <div class="col-lg-8">
        <div class="row g-2">
          <div class="col-md-4"><div class="document-item"><span class="doc-icon"><i class="bi bi-person-lines-fill"></i></span><div><strong>Identitas diri</strong><small>Nama lengkap, NISN, dan tanggal lahir</small></div></div></div>
          <div class="col-md-4"><div class="document-item"><span class="doc-icon coral-doc"><i class="bi bi-geo-alt"></i></span><div><strong>Informasi pribadi</strong><small>Alamat dan tempat lahir</small></div></div></div>
          <div class="col-md-4"><div class="document-item"><span class="doc-icon"><i class="bi bi-building"></i></span><div><strong>Informasi sekolah</strong><small>Asal sekolah dan jurusan pilihan</small></div></div></div>
        </div>
        <div class="document-note"><i class="bi bi-info-circle-fill me-2"></i>Formulir ini belum meminta unggahan berkas. Isi data sesuai dokumen yang kamu miliki.</div>
      </div>
    </div>
  </div>
</section>

<section class="container pb-5">
  <div class="campus-card">
    <div class="row align-items-center g-4">
      <div class="col-lg-7"><span class="section-kicker text-white-50">KENALI SEKOLAH KAMI</span><h2 class="fw-bold mt-2">Siap memulai perjalanan barumu?</h2><p class="mb-0">Jadilah bagian dari lingkungan belajar yang mendukung pengembangan keterampilan dan potensi diri.</p><a class="btn btn-light rounded-pill px-4 mt-4 fw-semibold" href="https://www.google.com/maps/search/?api=1&query=SMK+PGRI+2+Ponorogo" target="_blank" rel="noopener">Lihat Lokasi Sekolah <i class="bi bi-geo-alt ms-2"></i></a></div>
      <div class="col-lg-5"><div class="campus-map-art"><div class="map-road road-a"></div><div class="map-road road-b"></div><div class="map-block block-a"></div><div class="map-block block-b"></div><div class="map-pin"><i class="bi bi-geo-alt-fill"></i></div><div class="map-label"><strong>SMK PGRI 2</strong><small>Ponorogo</small></div><div class="map-spark spark-a">✦</div><div class="map-spark spark-b">✦</div></div></div>
    </div>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
