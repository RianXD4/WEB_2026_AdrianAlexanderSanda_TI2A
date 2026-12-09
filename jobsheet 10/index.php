<?php
 $page_title = "Beranda";
 include __DIR__ . '/includes/header.php';
 $config = require __DIR__ . 'includes/config.php'
?>

        <section>
            <h1><?php echo $config['db_host']?></h1>
            <h2>Selamat Datang di Sistem Perpustakaan Mini</h2>
            <p>Aplikasi sederhana untuk mngelola data buku dan anggota perpustakaan</p>
            <img src="dadline.png" alt="serem" width="10%">
        </section>
        <section>
            <h2>Ringkasan</h2>
            <article>
                <h3>Total Buku</h3>
                <p>12</p>
            </article>
            <article>
                <h3>Total Anggota</h3>
                <p>8</p>
            </article>
            <article>
                <h3>Sedang Dipinjam</h3>
                <p>3</p>
            </article>
            <article>
                <h3>Buku Terlambat</h3>
                <p>4</p>
            </article>
        </section>
      <?php include __DIR__ .'/includes/footer.php';?>