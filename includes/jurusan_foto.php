<?php

function jurusan_foto_dir()
{
    return dirname(__DIR__) . '/assets/images/jurusan';
}

function jurusan_foto_allowed_types()
{
    return [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
}

function jurusan_foto_extensions()
{
    return ['jpg', 'jpeg', 'png', 'webp'];
}

function jurusan_foto_find($kode)
{
    $slug = strtolower(preg_replace('/[^A-Za-z0-9_-]/', '', (string)$kode));
    if ($slug === '') {
        return null;
    }

    $dir = jurusan_foto_dir();
    if (!is_dir($dir)) {
        return null;
    }

    foreach (jurusan_foto_extensions() as $ext) {
        $filename = $slug . '.' . $ext;
        $fullPath = $dir . '/' . $filename;
        if (is_file($fullPath)) {
            return $filename;
        }
    }

    return null;
}

function jurusan_foto_url($kode, $prefix = '')
{
    $filename = jurusan_foto_find($kode);
    if ($filename === null) {
        return null;
    }

    $fullPath = jurusan_foto_dir() . '/' . $filename;
    $version = @filemtime($fullPath);
    $query = $version ? '?v=' . $version : '';

    return $prefix . 'assets/images/jurusan/' . $filename . $query;
}

function jurusan_foto_delete($kode)
{
    $slug = strtolower(preg_replace('/[^A-Za-z0-9_-]/', '', (string)$kode));
    if ($slug === '') {
        return false;
    }

    $dir = jurusan_foto_dir();
    if (!is_dir($dir)) {
        return false;
    }

    $deleted = false;
    foreach (jurusan_foto_extensions() as $ext) {
        $fullPath = $dir . '/' . $slug . '.' . $ext;
        if (is_file($fullPath)) {
            if (@unlink($fullPath)) {
                $deleted = true;
            }
        }
    }

    return $deleted;
}

function jurusan_foto_save($kode, $file, $maxBytes = 2097152)
{
    $slug = strtolower(preg_replace('/[^A-Za-z0-9_-]/', '', (string)$kode));
    if ($slug === '') {
        return [false, 'Kode jurusan tidak valid.'];
    }

    if (!is_array($file) || !isset($file['error'])) {
        return [false, 'Berkas foto tidak ditemukan.'];
    }

    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return [false, 'Pilih file foto terlebih dahulu.'];
    }

    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
        return [false, 'Ukuran foto melebihi batas maksimum yang diizinkan.'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [false, 'Gagal mengunggah foto. Silakan coba lagi.'];
    }

    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return [false, 'Berkas unggahan tidak valid.'];
    }

    $size = (int)($file['size'] ?? 0);
    if ($size <= 0 || $size > $maxBytes) {
        $maxMb = number_format($maxBytes / 1048576, 0);
        return [false, 'Ukuran foto maksimal ' . $maxMb . ' MB.'];
    }

    $mime = null;
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
        }
    }
    if (!$mime && function_exists('getimagesize')) {
        $info = @getimagesize($file['tmp_name']);
        $mime = $info['mime'] ?? null;
    }

    $allowed = jurusan_foto_allowed_types();
    if (!$mime || !isset($allowed[$mime])) {
        return [false, 'Format foto harus JPG, PNG, atau WEBP.'];
    }

    if (function_exists('getimagesize') && @getimagesize($file['tmp_name']) === false) {
        return [false, 'File yang dipilih bukan gambar yang valid.'];
    }

    $dir = jurusan_foto_dir();
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
        return [false, 'Folder penyimpanan foto jurusan tidak dapat dibuat.'];
    }

    $ext = $allowed[$mime];
    $targetPath = $dir . '/' . $slug . '.' . $ext;

    jurusan_foto_delete($kode);

    if (!@move_uploaded_file($file['tmp_name'], $targetPath)) {
        return [false, 'Gagal menyimpan file foto ke server.'];
    }

    return [true, 'Foto jurusan berhasil disimpan.'];
}
