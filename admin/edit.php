<?php
require '../config/koneksi.php';
$jurusanOptions = require '../includes/jurusan.php';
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

$fields = ['nama_lengkap','nisn','tempat_lahir','tanggal_lahir','jenis_kelamin','alamat','asal_sekolah','no_hp','jurusan'];
$labels = ['nama_lengkap'=>'Nama Lengkap','nisn'=>'NISN','tempat_lahir'=>'Tempat Lahir','tanggal_lahir'=>'Tanggal Lahir','jenis_kelamin'=>'Jenis Kelamin','alamat'=>'Alamat','asal_sekolah'=>'Asal Sekolah','no_hp'=>'Nomor HP','jurusan'=>'Pilihan Jurusan'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_verify_csrf();
    foreach ($fields as $field) {
        $input = $_POST[$field] ?? '';
        $student[$field] = is_string($input) ? trim($input) : '';
        if ($student[$field] === '') $errors[] = $labels[$field] . ' wajib diisi.';
    }
    if ($student['nisn'] !== '' && !preg_match('/^[0-9]{10}$/', $student['nisn'])) $errors[] = 'NISN harus tepat 10 digit angka.';
    if ($student['no_hp'] !== '' && !preg_match('/^[0-9]{10,15}$/', $student['no_hp'])) $errors[] = 'Nomor HP harus 10-15 digit angka.';
    if ($student['jenis_kelamin'] !== '' && !in_array($student['jenis_kelamin'], ['Laki-laki','Perempuan'], true)) $errors[] = 'Jenis kelamin tidak valid.';
    if ($student['jurusan'] !== '' && !array_key_exists($student['jurusan'], $jurusanOptions)) $errors[] = 'Pilihan jurusan tidak valid.';
    if ($student['tanggal_lahir'] !== '' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $student['tanggal_lahir']) || $student['tanggal_lahir'] > date('Y-m-d'))) $errors[] = 'Tanggal lahir tidak valid.';

    if (!$errors) {
        try {
            $sql = 'UPDATE pendaftaran SET nama_lengkap=:nama_lengkap, nisn=:nisn, tempat_lahir=:tempat_lahir, tanggal_lahir=:tanggal_lahir, jenis_kelamin=:jenis_kelamin, alamat=:alamat, asal_sekolah=:asal_sekolah, no_hp=:no_hp, jurusan=:jurusan WHERE id=:id';
            $update = $pdo->prepare($sql);
            $data = [];
            foreach ($fields as $field) $data[$field] = $student[$field];
            $data['id'] = (int)$id;
            $update->execute($data);
            $_SESSION['admin_notice'] = 'Data pendaftar berhasil diperbarui.';
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') $errors[] = 'NISN tersebut sudah digunakan pendaftar lain.';
            else throw $e;
        }
    }
}

require '_layout.php';
admin_header('Ubah Data Pendaftar');
?>
<div class="admin-page-heading"><div><span class="section-kicker">KELOLA DATA</span><h1 class="h2 fw-bold mt-2">Ubah Data Pendaftar</h1><p class="text-secondary mb-0">Perbarui informasi calon siswa dengan teliti.</p></div><a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a></div>
<form method="post" class="admin-edit-card">
  <input type="hidden" name="csrf_token" value="<?= e(admin_csrf_token()) ?>">
  <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <div class="row g-3">
  <?php foreach ($fields as $field): ?>
    <div class="<?= $field === 'alamat' ? 'col-12' : 'col-md-6' ?>">
      <label class="form-label" for="<?= e($field) ?>"><?= e($labels[$field]) ?></label>
      <?php if ($field === 'alamat'): ?>
        <textarea class="form-control" id="<?= e($field) ?>" name="<?= e($field) ?>" rows="3" required><?= e($student[$field]) ?></textarea>
      <?php elseif ($field === 'jenis_kelamin' || $field === 'jurusan'): ?>
        <select class="form-select" id="<?= e($field) ?>" name="<?= e($field) ?>" required>
          <option value="">Pilih <?= e(strtolower($labels[$field])) ?></option>
          <?php $options = $field === 'jenis_kelamin' ? ['Laki-laki','Perempuan'] : array_keys($jurusanOptions); foreach ($options as $option): ?>
            <option value="<?= e($option) ?>" <?= $student[$field] === $option ? 'selected' : '' ?>><?= e($field === 'jurusan' ? $jurusanOptions[$option]['name'] . ' (' . $option . ')' : $option) ?></option>
          <?php endforeach; ?>
        </select>
      <?php else: ?>
        <input class="form-control" type="<?= $field === 'tanggal_lahir' ? 'date' : ($field === 'no_hp' ? 'tel' : 'text') ?>" id="<?= e($field) ?>" name="<?= e($field) ?>" value="<?= e($student[$field]) ?>" required>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
  </div>
  <div class="d-flex justify-content-end gap-2 mt-4"><a href="index.php" class="btn btn-outline-secondary">Batal</a><button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1"></i>Simpan Perubahan</button></div>
</form>
<?php admin_footer(); ?>
