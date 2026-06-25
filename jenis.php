<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Karakter Kopi — Aksarasa Kopi</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>

<header>
    <h1>AKSARASA KOPI</h1>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="filosofi.php">Sejarah & Filosofi</a>
        <a href="jenis.php" style="color: var(--accent-gold); border-bottom: 1px solid var(--accent-gold);">Jenis Kopi</a>
        <a href="menu.php">Menu Kopi</a>
        <a href="kontak.php">Kontak</a>
    </nav>
</header>

<div class="page-header">
    <h2>Mengenal Karakter Biji</h2>
    <p>Setiap varietas memiliki bahasa dan nadanya sendiri saat menyentuh lidah.</p>
</div>

<section style="max-width: 1000px;">

    <!-- Arabika -->
    <div class="filosofi-box" style="margin-bottom: 30px;">
        <div style="display: flex; flex-wrap: wrap; gap: 25px;">
            <img src="arab.jpg" alt="Kopi Arabika" style="width: 250px; height: 250px; object-fit: cover; border-radius: 8px; border: 2px solid var(--accent-gold);">
            <div style="flex: 1; min-width: 300px;">
                <h3 style="font-size: 2rem; color: var(--text-light); margin-top: 0; border-bottom: 1px solid #3A261C; padding-bottom: 10px;">
                    <b style="color: var(--accent-gold);">01.</b> Arabika
                </h3>
                <p style="color: var(--text-muted); line-height: 1.8;">
                    Tumbuh di dataran tinggi yang dingin (di atas 1000 mdpl), Arabika adalah primadona bagi para penikmat kopi yang mencari kerumitan rasa. Proses pematangannya yang lambat membuat biji ini menyerap banyak nutrisi alam.
                </p>
                <ul style="color: var(--text-light); margin-top: 10px; padding-left: 20px;">
                    <li><b>Karakter Rasa:</b> Cenderung memiliki keasaman (acidity) yang menyegarkan, kaya akan aroma buah-buahan, bunga, hingga rempah lembut.</li>
                    <li><b>Body:</b> Ringan hingga sedang (tea-like).</li>
                    <li><b>Kadar Kafein:</b> Relatif rendah (1.2% - 1.5%), nyaman di lambung.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Robusta -->
    <div class="filosofi-box" style="margin-bottom: 30px;">
        <div style="display: flex; flex-wrap: wrap; gap: 25px;">
            <img src="robusta.jpg" alt="Kopi Robusta" style="width: 250px; height: 250px; object-fit: cover; border-radius: 8px; border: 2px solid var(--accent-gold);">
            <div style="flex: 1; min-width: 300px;">
                <h3 style="font-size: 2rem; color: var(--text-light); margin-top: 0; border-bottom: 1px solid #3A261C; padding-bottom: 10px;">
                    <b style="color: var(--accent-gold);">02.</b> Robusta
                </h3>
                <p style="color: var(--text-muted); line-height: 1.8;">
                    Sesuai namanya (Robust = Kuat), varietas ini sangat tangguh dan bisa tumbuh optimal di dataran rendah yang bersuhu hangat. Robusta adalah fondasi dari tradisi kopi tubruk dan kopi susu lokal Indonesia.
                </p>
                <ul style="color: var(--text-light); margin-top: 10px; padding-left: 20px;">
                    <li><b>Karakter Rasa:</b> Pahit yang kuat, tebal, dengan sentuhan rasa kayu (woody), kacang-kacangan (nutty), atau cokelat hitam gelap.</li>
                    <li><b>Body:</b> Sangat tebal (bold/heavy).</li>
                    <li><b>Kadar Kafein:</b> Tinggi (hingga 2.7%), cocok untuk pendongkrak energi.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- House Blend -->
    <div class="filosofi-box" style="margin-bottom: 30px; border-left: 5px solid var(--accent-gold);">
        <div style="display: flex; flex-wrap: wrap; gap: 25px;">
            <img src="mix.jpg" alt="House Blend Aksarasa" style="width: 250px; height: 250px; object-fit: cover; border-radius: 8px; border: 2px solid var(--accent-gold);">
            <div style="flex: 1; min-width: 300px;">
                <h3 style="font-size: 2rem; color: var(--text-light); margin-top: 0; border-bottom: 1px solid #3A261C; padding-bottom: 10px;">
                    <b style="color: var(--accent-gold);">03.</b> House Blend (Signature)
                </h3>
                <p style="color: var(--text-muted); line-height: 1.8;">
                    Ini adalah karya seni dari *Master Roaster* Aksarasa. House Blend adalah seni meracik (mencampurkan) beberapa jenis biji kopi—misalnya Arabika Gayo dan Robusta Dampit—untuk menutupi kekurangan satu sama lain dan menciptakan keseimbangan sempurna.
                </p>
                <ul style="color: var(--text-light); margin-top: 10px; padding-left: 20px;">
                    <li><b>Karakter Rasa:</b> Konsisten, seimbang antara pahit yang legit dan asam yang pas. Sangat cocok jika dicampur dengan susu atau gula aren.</li>
                    <li><b>Body:</b> Bulat (Round/Medium-heavy).</li>
                </ul>
            </div>
        </div>
    </div>

    <div style="text-align: center; margin-top: 50px;">
        <p style="font-size: 1.1rem; margin-bottom: 20px;">Sudah tahu selera Anda? Mari temukan racikannya di katalog kami.</p>
        <a href="menu.php" class="btn" style="padding: 15px 40px; font-size: 1.1rem; text-decoration: none;">Ke Menu Kopi</a>
    </div>

</section>

</body>
</html>