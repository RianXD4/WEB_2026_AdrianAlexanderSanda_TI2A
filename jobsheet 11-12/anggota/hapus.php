<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

csrf_verify();
require __DIR__ . '/../includes/koneksi.php';

$id = $_POST['id'] ?? null;
if ($id && ctype_digit((string) $id)) {
    try {
        $stmt = $pdo->prepare("DELETE FROM anggota WHERE id = :id");
        $stmt->execute(['id' => (int) $id]);
        $_SESSION['flash'] = ['type' => 'success', 'pesan' => 'Anggota berhasil dihapus'];
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $_SESSION['flash'] = [
            'type' => 'error',
            'pesan' => 'Anggota tidak bisa dihapus karena masih memiliki riwayat peminjaman.'
        ];
    }
}

header('Location: list.php');
exit;
