<?php 
include 'koneksi.php'; 

// Logika ketika tombol simpan ditekan
if(isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $ukuran = $_POST['ukuran'];
    $harga = $_POST['harga'];
    $gambar = $_POST['gambar'];

    $insert = mysqli_query($conn, "INSERT INTO produk (nama, kategori, ukuran, harga, gambar) VALUES ('$nama', '$kategori', '$ukuran', '$harga', '$gambar')");
    
    if($insert) {
        echo "<script>alert('Produk Aksarasa berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin — Aksarasa Kopi</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>

<header>
    <h1>DASHBOARD ADMIN</h1>
    <p>Kelola Stok dan Varian Menu Aksarasa</p>
    <nav><a href="index.php">&larr; Kembali ke Web Pembeli</a></nav>
</header>

<section style="max-width: 600px;">
    <h2>Tambah Menu Kopi Baru</h2>
    <form action="" method="POST">
        <label>Nama Olahan Kopi:</label>
        <input type="text" name="nama" placeholder="Contoh: Espresso Blend Literan" required>

        <label>Kategori Kopi:</label>
        <select name="kategori">
            <option value="Biji Kopi / Beans">Biji Kopi / Beans</option>
            <option value="Kopi Bubuk">Kopi Bubuk</option>
            <option value="Kopi Literan">Kopi Literan</option>
        </select>

        <label>Ukuran / Volume:</label>
        <input type="text" name="ukuran" placeholder="Contoh: 250gr, 1 Liter" required>

        <label>Harga (Rp):</label>
        <input type="text" name="harga" placeholder="Contoh: Rp 60.000" required>

        <label>URL Gambar Kopi:</label>
        <input type="url" name="gambar" value="https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?q=80&w=400" required>

        <button type="submit" name="submit" class="btn" style="width: 100%; margin-top: 15px;">Simpan ke phpMyAdmin</button>
    </form>
</section>

</body>
</html>