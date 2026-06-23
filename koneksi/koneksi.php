<?php
// koneksi/koneksi.php

$host = "localhost";
$username = "root"; // Default XAMPP
$password = ""; // Default XAMPP (kosong)
$database = "DB_UAS_PBO_TRPL1B_MirzaWildanmusyarif";

$conn = new mysqli($host, $username, $password, $database);

// Cek apakah koneksi berhasil
if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}
?>