<?php
session_start();
require 'config/koneksi.php';
$jurusanOptions = require 'includes/jurusan.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: daftar.php'); exit;
}

$fields = ['nama_lengkap','nisn','tempat_lahir','tanggal_lahir','jenis_kelamin','alamat','asal_sekolah','no_hp','jurusan'];
$data = [];
foreach ($fields as $field) $data[$field] = trim($_POST[$field] ?? '');

$errors = [];
$labels = [
    'nama_lengkap'=>'Nama lengkap','nisn'=>'NISN','tempat_lahir'=>'Tempat lahir',
    'tanggal_lahir'=>'Tanggal lahir','jenis_kelamin'=>'Jenis kelamin','alamat'=>'Alamat',
    'asal_sekolah'=>'Asal sekolah','no_hp'=>'Nomor HP','jurusan'=>'Jurusan'
];
foreach ($labels as $key=>$label) {
    if ($data[$key] === '') $errors[] = "$label wajib diisi.";
}
if ($data['nisn'] !== '' && !preg_match('/^[0-9]{10}$/', $data['nisn'])) $errors[] = 'NISN harus terdiri dari tepat 10 digit angka.';
if ($data['no_hp'] !== '' && !preg_match('/^[0-9]{10,15}$/', $data['no_hp'])) $errors[] = 'Nomor HP harus berisi 10 sampai 15 digit angka.';
if ($data['jenis_kelamin'] !== '' && !in_array($data['jenis_kelamin'], ['Laki-laki','Perempuan'], true)) $errors[] = 'Jenis kelamin tidak valid.';
if ($data['jurusan'] !== '' && !array_key_exists($data['jurusan'], $jurusanOptions)) $errors[] = 'Pilihan jurusan tidak valid.';
if ($data['tanggal_lahir'] !== '' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/',$data['tanggal_lahir']) || $data['tanggal_lahir'] > date('Y-m-d'))) $errors[] = 'Tanggal lahir tidak valid.';

if ($errors) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['old'] = $data;
    header('Location: daftar.php'); exit;
}

try {
    $check = $pdo->prepare('SELECT id FROM pendaftaran WHERE nisn = :nisn LIMIT 1');
    $check->execute(['nisn'=>$data['nisn']]);
    if ($check->fetch()) {
        $_SESSION['form_errors'] = ['NISN tersebut sudah terdaftar. Gunakan NISN yang berbeda.'];
        $_SESSION['old'] = $data;
        header('Location: daftar.php'); exit;
    }

    $sql = 'INSERT INTO pendaftaran
      (nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan)
      VALUES
      (:nama_lengkap, :nisn, :tempat_lahir, :tanggal_lahir, :jenis_kelamin, :alamat, :asal_sekolah, :no_hp, :jurusan)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);
    $id = (int)$pdo->lastInsertId();

    header('Location: hasil.php?id=' . $id); exit;
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        $_SESSION['form_errors'] = ['NISN sudah terdaftar. Silakan periksa kembali.'];
        $_SESSION['old'] = $data;
        header('Location: daftar.php'); exit;
    }
    error_log($e->getMessage());
    http_response_code(500);
    exit('Terjadi kesalahan saat menyimpan data. Silakan periksa koneksi database.');
}
