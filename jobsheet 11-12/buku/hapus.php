<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: list.php');
    exit;
}

csrf_verify();
require __DIR__ . '/../includes/koneksi.php';

$id = $_POST['id'] ?? null;
if ($id && ctype_digit((string) $id)) {
    try {
        $stmt = $pdo->prepare("DELETE FROM buku WHERE id = :id");
        $stmt->execute(['id' => (int) $id]);
        $_SESSION['flash'] = ['type' => 'success', 'pesan' => 'Buku berhasil dihapus'];
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $_SESSION['flash'] = [
            'type' => 'error',
            'pesan' => 'Buku tidak bisa dihapus karena masih memiliki riwayat peminjaman.'
        ];
    }
}

header('location: list.php');
exit;
