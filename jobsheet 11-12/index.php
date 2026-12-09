<?php
$page_title = "Beranda";
require __DIR__ . '/includes/koneksi.php';
include __DIR__ . '/includes/header.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$totalBuku = (int) $pdo->query("SELECT COUNT(*) FROM buku")->fetchColumn();
$totalAnggota = (int) $pdo->query("SELECT COUNT(*) FROM anggota")->fetchColumn();
$sedangDipinjam = (int) $pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status = 'dipinjam'")->fetchColumn();
$bukuTerlambat = (int) $pdo->query(
    "SELECT COUNT(*) FROM peminjaman
     WHERE status = 'dipinjam'
       AND tanggal_pinjam < CURRENT_DATE - INTERVAL '14 days'"
)->fetchColumn();

$transaksiTerbaru = [];
if (isset($_SESSION['user_id'])) {
    $transaksiTerbaru = $pdo->query(
        "SELECT a.nama, b.judul, p.tanggal_pinjam, p.status
         FROM peminjaman p
         JOIN buku b ON b.id = p.buku_id
         JOIN anggota a ON a.id = p.anggota_id
         ORDER BY p.id DESC
         LIMIT 5"
    )->fetchAll(PDO::FETCH_ASSOC);
}
?>

        <section>
            <h2>Selamat Datang di Sistem Perpustakaan Mini</h2>
            <?php if ($flash) : ?>
                <p class="flash flash-<?php echo e($flash['type']); ?>"><?php echo e($flash['pesan']); ?></p>
            <?php endif; ?>
            <p>Aplikasi sederhana untuk mengelola data buku, anggota, dan peminjaman perpustakaan.</p>
            <img src="dadline.png" alt="seram" width="10%">
        </section>
        <section>
            <h2>Ringkasan</h2>
            <article>
                <h3>Total Buku</h3>
                <p><?php echo $totalBuku; ?></p>
            </article>
            <article>
                <h3>Total Anggota</h3>
                <p><?php echo $totalAnggota; ?></p>
            </article>
            <article>
                <h3>Sedang Dipinjam</h3>
                <p><?php echo $sedangDipinjam; ?></p>
            </article>
            <article>
                <h3>Buku Terlambat</h3>
                <p><?php echo $bukuTerlambat; ?></p>
            </article>
        </section>

        <?php if (isset($_SESSION['user_id'])) : ?>
            <section>
                <h2>Aksi Cepat</h2>
                <p class="quick-actions">
                    <a href="peminjaman/tambah.php" class="btn-primary">+ Peminjaman Baru</a>
                    <a href="peminjaman/kembali.php" class="btn-primary">+ Pengembalian</a>
                </p>
            </section>

            <section>
                <h2>Transaksi Terbaru</h2>
                <div class="table-responsive">
                    <table border="1">
                        <thead>
                            <tr>
                                <th>Anggota</th>
                                <th>Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($transaksiTerbaru)) : ?>
                                <tr>
                                    <td colspan="4">Belum ada transaksi peminjaman.</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($transaksiTerbaru as $trx) : ?>
                                    <tr>
                                        <td><?php echo e($trx['nama']); ?></td>
                                        <td><?php echo e($trx['judul']); ?></td>
                                        <td><?php echo e(date('d/m/Y', strtotime($trx['tanggal_pinjam']))); ?></td>
                                        <td><?php echo $trx['status'] === 'dipinjam' ? 'Dipinjam' : 'Selesai'; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>
      <?php include __DIR__ .'/includes/footer.php';?>
