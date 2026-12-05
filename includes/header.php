<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= isset($pageTitle) ? e($pageTitle) . ' | PPDB SMK PGRI 2 Ponorogo' : 'PPDB SMK PGRI 2 Ponorogo' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/style.css?v=<?= @filemtime(__DIR__ . '/../assets/css/style.css') ?: '1' ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark site-nav">
  <div class="container">
    <a class="navbar-brand" href="index.php" aria-label="Beranda PPDB">
      <span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
      <span class="brand-copy"><strong>PPDB SMK PGRI 2</strong><small>Ponorogo</small></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <div class="navbar-nav ms-auto">
        <a class="nav-link <?= ($pageTitle === 'Beranda') ? 'active' : '' ?>" href="index.php">Beranda</a>
        <a class="nav-link" href="index.php#alur">Alur</a>
        <a class="nav-link" href="index.php#jurusan-list">Jurusan</a>
        <a class="nav-link <?= ($pageTitle === 'Formulir Pendaftaran') ? 'active' : '' ?>" href="daftar.php">Pendaftaran</a>
        <a class="btn nav-cta ms-lg-3" href="daftar.php">Daftar Sekarang <i class="bi bi-arrow-right ms-1"></i></a>
      </div>
    </div>
  </div>
</nav>
<main>
