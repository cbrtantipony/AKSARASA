<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Menu — Aksarasa Kopi</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>

<header>
    <h1>AKSARASA KOPI</h1>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="filosofi.php">Filosofi & Jenis</a>
        <a href="menu.php" style="color: var(--accent-color);">Menu Kopi</a>
        <a href="kontak.php">Kontak</a>
    </nav>
</header>

<div class="page-header">
    <h2>Katalog Aksarasa</h2>
    <p>Pilih olahan kopi terbaik kami, disangrai dengan presisi dan dedikasi.</p>
</div>

<section style="border: none; padding-top: 0;">
    <div class="menu-grid">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
        while($row = mysqli_fetch_array($query)) {
        ?>
            <div class="card">
    <img src="<?php echo $row['gambar']; ?>" alt="<?php echo $row['nama']; ?>">
    <span style="display: block; margin-top: 15px; font-size: 0.8rem; color: var(--accent-gold); letter-spacing: 2px; text-transform: uppercase;">
        <?php echo $row['kategori']; ?>
    </span>
    <h3><?php echo $row['nama']; ?></h3>
    <p>Ukuran: <?php echo $row['ukuran']; ?></p>
    <p class="harga"><?php echo $row['harga']; ?></p>
    
    <a href="https://wa.me/6281234567890?text=Halo%20Aksarasa%20Kopi,%20saya%20mau%20pesan%20<?php echo urlencode($row['nama']); ?>%20ukuran%20<?php echo urlencode($row['ukuran']); ?>" target="_blank" class="btn" style="text-decoration:none; display:block; text-align:center;">Pesan via WA</a>
</div>
        <?php } ?>
    </div>
</section>

</body>
</html>