<?php
require __DIR__ . '/../includes/auth.php';
$page_title = "Riwayat Peminjaman";
require __DIR__ . '/../includes/koneksi.php';
include __DIR__ . '/../includes/header.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$daftarAnggota = $pdo->query("SELECT * FROM anggota ORDER BY nama")->fetchAll(PDO::FETCH_ASSOC);
$anggotaId = $_GET['anggota_id'] ?? '';
$anggotaTerpilih = null;
$riwayat = [];

if ($anggotaId !== '' && ctype_digit((string) $anggotaId)) {
    $anggotaId = (int) $anggotaId;

    foreach ($daftarAnggota as $anggota) {
        if ((int) $anggota['id'] === $anggotaId) {
            $anggotaTerpilih = $anggota;
            break;
        }
    }

    $stmt = $pdo->prepare(
        "SELECT b.judul, p.tanggal_pinjam, p.tanggal_kembali, p.status
         FROM peminjaman p
         JOIN buku b ON b.id = p.buku_id
         WHERE p.anggota_id = :id
         ORDER BY p.tanggal_pinjam DESC, p.id DESC"
    );
    $stmt->execute(['id' => $anggotaId]);
    $riwayat = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
        <section>
            <h2>Riwayat Peminjaman<?php echo $anggotaTerpilih ? ' — ' . e($anggotaTerpilih['nama']) : ''; ?></h2>
            <?php if ($flash) : ?>
                <p class="flash flash-<?php echo e($flash['type']); ?>"><?php echo e($flash['pesan']); ?></p>
            <?php endif; ?>

            <?php if (empty($daftarAnggota)) : ?>
                <p class="flash flash-error">Belum ada data anggota.</p>
            <?php else : ?>
                <div class="search-box">
                    <form method="get" action="riwayat.php">
                        <span>
                            <label for="anggota_id">Pilih Anggota</label>
                            <select name="anggota_id" id="anggota_id" required>
                                <option value="">-- Pilih Anggota --</option>
                                <?php foreach ($daftarAnggota as $anggota) : ?>
                                    <option value="<?php echo (int) $anggota['id']; ?>" <?php echo (string) $anggotaId === (string) $anggota['id'] ? 'selected' : ''; ?>>
                                        <?php echo e($anggota['nama'] . ' (' . $anggota['no_anggota'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </span>
                        <button type="submit">Lihat Riwayat</button>
                    </form>
                </div>
            <?php endif; ?>

            <?php if ($anggotaTerpilih) : ?>
                <div class="table-responsive" style="margin-top: 1.5rem;">
                    <table border="1">
                        <thead>
                            <tr>
                                <th>Buku</th>
                                <th>Pinjam</th>
                                <th>Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($riwayat)) : ?>
                                <tr>
                                    <td colspan="4">Belum ada riwayat peminjaman untuk anggota ini.</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($riwayat as $r) : ?>
                                    <tr>
                                        <td><?php echo e($r['judul']); ?></td>
                                        <td><?php echo e($r['tanggal_pinjam'] ? date('d/m/Y', strtotime($r['tanggal_pinjam'])) : '-'); ?></td>
                                        <td><?php echo e($r['tanggal_kembali'] ? date('d/m/Y', strtotime($r['tanggal_kembali'])) : '-'); ?></td>
                                        <td><?php echo $r['status'] === 'dipinjam' ? 'Dipinjam' : 'Selesai'; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
        <?php include __DIR__ . '/../includes/footer.php'; ?>
