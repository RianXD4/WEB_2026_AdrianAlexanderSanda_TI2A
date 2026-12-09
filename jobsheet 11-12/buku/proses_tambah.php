<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/csrf.php';
csrf_verify();
require __DIR__ . "/../includes/koneksi.php";

$judul = trim($_POST['judul'] ?? '');
$pengarang = trim($_POST['pengarang'] ?? '');
$tahun = $_POST['tahun'] ?? '';
$isbn = trim($_POST['isbn'] ?? '');
$stok = $_POST['stok'] ?? '';
$kategori = trim($_POST['kategori'] ?? '');

$error = [];
$tahunSekarang = (int) date('Y');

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
    header('Location: tambah.php');
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO buku (judul, pengarang, tahun, isbn, stok, kategori)
    VALUES (:judul, :pengarang, :tahun, :isbn, :stok, :kategori)
    RETURNING id"
);

$stmt->execute([
    'judul' => $judul,
    'pengarang' => $pengarang,
    'tahun' => (int) $tahun,
    'isbn' => $isbn,
    'stok' => (int) $stok,
    'kategori' => $kategori,
]);

$_SESSION['flash'] = ['type' => 'success', 'pesan' => 'Buku berhasil ditambahkan'];
header('Location: list.php');
exit;
