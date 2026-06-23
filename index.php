<?php
// Memanggil koneksi dan semua class anak
require_once 'koneksi/koneksi.php';
require_once 'KaryawanTetap.php';
require_once 'KaryawanKontrak.php';
require_once 'KaryawanMagang.php';

// Mengambil data dari database
$sql = "SELECT * FROM tabel_karyawan";
$result = $conn->query($sql);

// Membuat 3 array kosong untuk mengelompokkan data
$karyawanTetap = [];
$karyawanKontrak = [];
$karyawanMagang = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Polimorfisme & Pengelompokan: Membuat objek sesuai jenis dan memasukannya ke array masing-masing
        if ($row['jenis_karyawan'] == 'Tetap') {
            $karyawanTetap[] = new KaryawanTetap(
                $row['id_karyawan'], $row['nama_karyawan'], $row['departemen'], 
                $row['hari_kerja_masuk'], $row['gaji_dasar_per_hari'], 
                $row['tunjangan_kesehatan'], $row['opsi_saham_id']
            );
        } elseif ($row['jenis_karyawan'] == 'Kontrak') {
            $karyawanKontrak[] = new KaryawanKontrak(
                $row['id_karyawan'], $row['nama_karyawan'], $row['departemen'], 
                $row['hari_kerja_masuk'], $row['gaji_dasar_per_hari'], 
                $row['durasi_kontrak_bulan'], $row['agensi_penyalur']
            );
        } elseif ($row['jenis_karyawan'] == 'Magang') {
            $karyawanMagang[] = new KaryawanMagang(
                $row['id_karyawan'], $row['nama_karyawan'], $row['departemen'], 
                $row['hari_kerja_masuk'], $row['gaji_dasar_per_hari'], 
                $row['uang_saku_bulanan'], $row['sertifikat_kampus_merdeka']
            );
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji Karyawan - UAS PBO</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; padding: 20px; color: #333; }
        h1 { text-align: center; color: #2c3e50; margin-bottom: 30px; }
        h2 { color: #2980b9; border-bottom: 2px solid #2980b9; padding-bottom: 5px; margin-top: 40px; }
        table { width: 100%; border-collapse: collapse; background: white; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #34495e; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
        .gaji { font-weight: bold; color: #27ae60; }
    </style>
</head>
<body>

    <h1>Sistem Informasi Slip Gaji Karyawan</h1>

    <!-- TABEL KARYAWAN TETAP -->
    <h2>1. Karyawan Tetap</h2>
    <table>
        <tr>
            <th>Nama Karyawan</th>
            <th>Departemen</th>
            <th>Kehadiran</th>
            <th>Spesifikasi Jabatan (Tunjangan & Saham)</th>
            <th>Gaji Bersih</th>
        </tr>
        <?php foreach ($karyawanTetap as $karyawan): ?>
        <tr>
            <td><?= $karyawan->getNamaKaryawan() ?></td>
            <td><?= $karyawan->getDepartemen() ?></td>
            <td><?= $karyawan->getHariKerjaMasuk() ?> Hari</td>
            <td><?= $karyawan->tampilkanProfilKaryawan() ?></td>
            <td class="gaji">Rp <?= number_format($karyawan->hitungGajiBersih(), 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <!-- TABEL KARYAWAN KONTRAK -->
    <h2>2. Karyawan Kontrak</h2>
    <table>
        <tr>
            <th>Nama Karyawan</th>
            <th>Departemen</th>
            <th>Kehadiran</th>
            <th>Spesifikasi Jabatan (Durasi & Agensi)</th>
            <th>Gaji Bersih</th>
        </tr>
        <?php foreach ($karyawanKontrak as $karyawan): ?>
        <tr>
            <td><?= $karyawan->getNamaKaryawan() ?></td>
            <td><?= $karyawan->getDepartemen() ?></td>
            <td><?= $karyawan->getHariKerjaMasuk() ?> Hari</td>
            <td><?= $karyawan->tampilkanProfilKaryawan() ?></td>
            <td class="gaji">Rp <?= number_format($karyawan->hitungGajiBersih(), 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <!-- TABEL KARYAWAN MAGANG -->
    <h2>3. Karyawan Magang</h2>
    <table>
        <tr>
            <th>Nama Karyawan</th>
            <th>Departemen</th>
            <th>Kehadiran</th>
            <th>Spesifikasi Jabatan (Uang Saku & Sertifikat)</th>
            <th>Gaji Bersih</th>
        </tr>
        <?php foreach ($karyawanMagang as $karyawan): ?>
        <tr>
            <td><?= $karyawan->getNamaKaryawan() ?></td>
            <td><?= $karyawan->getDepartemen() ?></td>
            <td><?= $karyawan->getHariKerjaMasuk() ?> Hari</td>
            <td><?= $karyawan->tampilkanProfilKaryawan() ?></td>
            <td class="gaji">Rp <?= number_format($karyawan->hitungGajiBersih(), 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>