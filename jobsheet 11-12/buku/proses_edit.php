<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/csrf.php';
csrf_verify();
require __DIR__ . "/../includes/koneksi.php";

$id = $_POST['id'] ?? null;
$judul = trim($_POST['judul'] ?? '');
$pengarang = trim($_POST['pengarang'] ?? '');
$tahun = $_POST['tahun'] ?? '';
$isbn = trim($_POST['isbn'] ?? '');
$stok = $_POST['stok'] ?? '';
$kategori = trim($_POST['kategori'] ?? '');

$error = [];
$tahunSekarang = (int) date('Y');

if (!$id || !ctype_digit((string) $id)) {
    $error[] = "Data buku tidak valid.";
}
if ($judul === '') {
    $error[] = "Judul wajib diisi.";
}
if ($pengarang === '') {
    $error[] = "Pengarang wajib diisi.";
}
if (!is_numeric($tahun) || (int) $tahun < 1900 || (int) $tahun > $tahunSekarang) {
    $error[] = "Tahun harus diantara 1900 - {$tahunSekarang}.";
}
if (!is_numeric($stok) || (int) $stok < 0) {
    $error[] = "Stok tidak boleh negatif.";
}
if (!in_array($kategori, ['fiksi', 'non-fiksi', 'referensi'], true)) {
    $error[] = "Kategori tidak valid.";
}

if (!empty($error)) {
    $_SESSION["flash"] = ['type' => 'error', 'pesan' => implode(' ', $error)];
    header('Location: ' . ($id ? 'edit.php?id=' . urlencode((string) $id) : 'list.php'));
    exit;
}

$id = (int) $id;

$stmt = $pdo->prepare(
    "UPDATE buku
     SET judul = :judul, pengarang = :pengarang, tahun = :tahun,
         isbn = :isbn, stok = :stok, kategori = :kategori
     WHERE id = :id"
);
$stmt->execute([
    'judul' => $judul,
    'pengarang' => $pengarang,
    'tahun' => (int) $tahun,
    'isbn' => $isbn,
    'stok' => (int) $stok,
    'kategori' => $kategori,
    'id' => $id,
]);

$_SESSION['flash'] = ['type' => 'success', 'pesan' => 'Buku berhasil diedit'];
header('Location: list.php');
exit;
