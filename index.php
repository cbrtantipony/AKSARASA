<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aksarasa Kopi — Rasa yang Bercerita</title>
    <!-- Memastikan CSS selalu ter-update -->
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>

<header>
    <h1>AKSARASA KOPI</h1>
    <p><i>"Setiap Sesapan Punya Aksara dan Rasa Sendiri"</i></p>
    <nav>
        <a href="index.php" style="color: var(--accent-gold); border-bottom: 1px solid var(--accent-gold);">Beranda</a>
        <a href="filosofi.php">Sejarah & Filosofi</a>
        <a href="jenis.php">Jenis Kopi</a>
        <a href="menu.php">Menu Kopi</a>
        <a href="kontak.php">Kontak</a>
        <a href="admin.php" style="font-size: 0.85rem; margin-left: 20px; color: var(--text-muted); border: none;">[ Halaman Admin ]</a>
    </nav>
</header>

<div class="page-header" style="padding-bottom: 20px; border-bottom: none;">
    <h2>Selamat Datang di Aksarasa</h2>
</div>

<!-- Section: Tentang & Foto Kedai -->
<section id="tentang" style="max-width: 1000px; padding-top: 0;">
    
    <!-- Wadah elegan tanpa padding agar foto bisa menyentuh pinggir (edge-to-edge) -->
    <div class="filosofi-box" style="padding: 0; overflow: hidden; display: flex; flex-wrap: wrap; align-items: stretch; border-top: 3px solid var(--accent-gold);">
        
        <!-- KOLOM KIRI: Foto Kedai -->
        <div style="flex: 1; min-width: 300px; position: relative;">
            <!-- 
                 Ganti URL di dalam src="" di bawah ini dengan nama file fotomu nanti.
                 Contoh jika file fotonya satu folder: src="foto-kedaiku.jpg"
            -->
            <img src="kopisop.jpg" alt="Suasana Kedai Aksarasa" style="width: 100%; height: 100%; object-fit: cover; min-height: 450px; display: block; filter: brightness(0.85) contrast(1.1); border-right: 2px solid #3A261C;">
        </div>
        
        <!-- KOLOM KANAN: Teks Identitas -->
        <div style="flex: 1.2; min-width: 300px; padding: 50px 40px; text-align: center; display: flex; flex-direction: column; justify-content: center;">
            <h2 style="font-family: 'Playfair Display', serif; font-size: 2.2rem; color: var(--accent-gold); margin-top: 0; margin-bottom: 20px; border: none;">
                Ruang Seduh Kami
            </h2>
            
            <p style="line-height: 1.9; font-size: 1.1rem; color: var(--text-light); margin-bottom: 25px;">
                Dilahirkan dari kecintaan mendalam terhadap cita rasa lokal, <b style="color: var(--accent-gold);">Aksarasa Kopi</b> hadir untuk merajut cerita di balik setiap biji pilihan. Kami mempertemukan tradisi sangrai klasik dengan kebutuhan modern, menghadirkan kopi berkualitas langsung ke cangkir Anda.
            </p>

            <p style="font-style: italic; color: var(--text-muted); margin-bottom: 35px; padding: 0 20px;">
                "Lebih dari sekadar tempat pemanggangan, kedai kami adalah ruang hangat untuk setiap aksara yang ingin Anda tulis atau perbincangkan."
            </p>
            
            <div>
                <a href="menu.php" class="btn" style="padding: 12px 30px; font-size: 1rem; text-decoration: none; display: inline-block;">
                    Lihat Katalog Menu
                </a>
            </div>
        </div>

    </div>
</section>

</body>
</html>