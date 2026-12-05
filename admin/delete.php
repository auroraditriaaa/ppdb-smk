<?php
require '../config/koneksi.php';
require_once '../includes/admin_auth.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
admin_verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID pendaftaran tidak valid.');
}
$stmt = $pdo->prepare('DELETE FROM pendaftaran WHERE id = :id');
$stmt->execute(['id' => $id]);
$_SESSION['admin_notice'] = $stmt->rowCount() ? 'Data pendaftar berhasil dihapus.' : 'Data pendaftar sudah tidak tersedia.';
header('Location: index.php');
exit;
