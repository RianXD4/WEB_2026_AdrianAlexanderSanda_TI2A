<?php
require __DIR__ . '/../includes/auth.php';
$page_title = "Pengembalian Buku";
require __DIR__ . '/../includes/koneksi.php';
include __DIR__ . '/../includes/header.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$keyword = trim($_GET['q'] ?? '');

$sql = "SELECT p.id, b.judul, a.nama, p.tanggal_pinjam
        FROM peminjaman p
        JOIN buku b ON b.id = p.buku_id
        JOIN anggota a ON a.id = p.anggota_id
        WHERE p.status = 'dipinjam'";
$params = [];

if ($keyword !== '') {
    $sql .= " AND (a.nama ILIKE :kw_nama OR b.judul ILIKE :kw_judul)";
    $params['kw_nama'] = '%' . $keyword . '%';
    $params['kw_judul'] = '%' . $keyword . '%';
}

$sql .= " ORDER BY p.tanggal_pinjam ASC, p.id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$daftarPeminjaman = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
        <section>
            <h2>Pengembalian Buku</h2>
            <?php if ($flash) : ?>
                <p class="flash flash-<?php echo e($flash['type']); ?>"><?php echo e($flash['pesan']); ?></p>
            <?php endif; ?>

            <div class="search-box">
                <form method="get" action="kembali.php">
                    <span>
                        <label for="search-input">Cari nama anggota / judul buku</label>
                        <input type="text" id="search-input" name="q" value="<?php echo e($keyword); ?>" placeholder="Ketik nama anggota atau judul buku.....">
                    </span>
                    <button type="submit">Cari</button>
                </form>
            </div>

            <div class="table-responsive">
                <table border="1">
                    <thead>
                        <tr>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($daftarPeminjaman)) : ?>
                            <tr>
                                <td colspan="4">Tidak ada transaksi peminjaman aktif.</td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($daftarPeminjaman as $peminjaman) : ?>
                                <tr>
                                    <td><?php echo e($peminjaman['nama']); ?></td>
                                    <td><?php echo e($peminjaman['judul']); ?></td>
                                    <td><?php echo e(date('d/m/Y', strtotime($peminjaman['tanggal_pinjam']))); ?></td>
                                    <td>
                                        <form class="form-kembali" method="post" action="proses_kembali.php">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="id" value="<?php echo (int) $peminjaman['id']; ?>">
                                            <button type="submit" class="btn-kembali">Kembalikan</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
        <?php include __DIR__ . '/../includes/footer.php'; ?>
