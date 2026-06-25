<?php
$host = "localhost";
$user = "root"; // Sesuaikan dengan user phpMyAdmin kamu (biasanya root)
$pass = "";     // Sesuaikan dengan password phpMyAdmin kamu (biasanya kosong)
$db   = "aksarasa_kopi";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>