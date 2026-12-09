<?php
require __DIR__ . '/../includes/auth.php';
$page_title = "Peminjaman Baru";
require __DIR__ . '/../includes/koneksi.php';
include __DIR__ . '/../includes/header.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$daftarAnggota = $pdo->query("SELECT * FROM anggota ORDER BY nama")->fetchAll(PDO::FETCH_ASSOC);
$daftarBukuTersedia = $pdo->query("SELECT * FROM buku WHERE stok > 0 ORDER BY judul")->fetchAll(PDO::FETCH_ASSOC);
$hariIni = date('Y-m-d');
?>
        <section>
            <h2>Form Peminjaman Buku</h2>
            <?php if ($flash) : ?>
                <p class="flash flash-<?php echo e($flash['type']); ?>"><?php echo e($flash['pesan']); ?></p>
            <?php endif; ?>

            <?php if (empty($daftarAnggota)) : ?>
                <p class="flash flash-error">Belum ada data anggota. Tambahkan anggota terlebih dahulu.</p>
            <?php elseif (empty($daftarBukuTersedia)) : ?>
                <p class="flash flash-error">Tidak ada buku dengan stok tersedia saat ini.</p>
            <?php else : ?>
                <form id="form-peminjaman" action="proses_tambah.php" method="POST">
                    <?php echo csrf_field(); ?>
                    <p>
                        <label for="anggota_id">Anggota</label><br>
                        <select name="anggota_id" id="anggota_id" required>
                            <option value="">-- Pilih Anggota --</option>
                            <?php foreach ($daftarAnggota as $anggota) : ?>
                                <option value="<?php echo (int) $anggota['id']; ?>">
                                    <?php echo e($anggota['nama'] . ' (' . $anggota['no_anggota'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </p>
                    <p>
                        <label for="buku_id">Buku</label><br>
                        <select name="buku_id" id="buku_id" required>
                            <option value="">-- Pilih Buku --</option>
                            <?php foreach ($daftarBukuTersedia as $buku) : ?>
                                <option value="<?php echo (int) $buku['id']; ?>">
                                    <?php echo e($buku['judul'] . ' — stok: ' . $buku['stok']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </p>
                    <p>
                        <label for="tanggal_pinjam">Tanggal Pinjam</label><br>
                        <input type="date" id="tanggal_pinjam" value="<?php echo e($hariIni); ?>" readonly>
                    </p>
                    <p>
                        <button type="submit">Simpan Peminjaman</button>
                    </p>
                </form>
            <?php endif; ?>
        </section>
        <?php include __DIR__ . '/../includes/footer.php'; ?>
