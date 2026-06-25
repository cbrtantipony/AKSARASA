<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kontak — Aksarasa Kopi</title>
    <!-- Trik v=time() agar desain selalu update -->
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>

<header>
    <h1>AKSARASA KOPI</h1>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="filosofi.php">Filosofi & Jenis</a>
        <a href="menu.php">Menu Kopi</a>
        <a href="kontak.php" style="color: var(--accent-gold); border-bottom: 1px solid var(--accent-gold);">Kontak</a>
    </nav>
</header>

<div class="page-header">
    <h2>Hubungi Aksarasa</h2>
    <p>Mari berbincang soal rasa, kerja sama, atau pesanan khusus.</p>
</div>

<section style="max-width: 600px;">
    <!-- Menggunakan class filosofi-box dari CSS agar kotaknya berwarna kayu gelap elegan -->
    <div class="filosofi-box" style="text-align: center;">
        <p style="font-size: 1.1rem; color: var(--text-muted); margin-bottom: 30px;">
            Ingin menyajikan Aksarasa di kedai kopi Anda atau memesan untuk acara spesial?
        </p>
        
        <div style="margin: 20px 0; font-size: 1.2rem; line-height: 2;">
            <p>📱 <b style="color: var(--accent-gold);">WhatsApp:</b> <a href="https://wa.me/6281344386964" style="color: var(--text-light); text-decoration: none; transition: 0.3s;">+62 813-4438-6964</a></p>
            <p>📸 <b style="color: var(--accent-gold);">Instagram:</b> <a href="#" style="color: var(--text-light); text-decoration: none; transition: 0.3s;">@aksarasakopi</a></p>
            <p>📍 <b style="color: var(--accent-gold);">Alamat Sangrai:</b> Jl. Asia Afrika Bandung</p>
        </div>
    </div>
</section>

</body>
</html>