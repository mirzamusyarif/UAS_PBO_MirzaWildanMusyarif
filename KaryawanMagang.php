<?php
// KaryawanMagang.php
require_once 'Karyawan.php';

class KaryawanMagang extends Karyawan {
    private $uangSakuBulanan;
    private $sertifikatKampusMerdeka;

    public function __construct($id_karyawan, $nama_karyawan, $departemen, $hariKerjaMasuk, $gajiDasarPerHari, $uangSakuBulanan, $sertifikatKampusMerdeka) {
        parent::__construct($id_karyawan, $nama_karyawan, $departemen, $hariKerjaMasuk, $gajiDasarPerHari);
        $this->uangSakuBulanan = $uangSakuBulanan;
        $this->sertifikatKampusMerdeka = $sertifikatKampusMerdeka;
    }

    // Polimorfisme: Gaji hari kerja + Uang Saku Bulanan
    // Polimorfisme (Overriding)
    public function hitungGajiBersih() {
        return ($this->hariKerjaMasuk * $this->gajiDasarPerHari) * 0.80;
    }

    // Polimorfisme: Menampilkan info spesifik
    public function tampilkanProfilKaryawan() {
        return "Uang Saku: Rp " . number_format($this->uangSakuBulanan, 0, ',', '.') . " | Sertifikat: {$this->sertifikatKampusMerdeka}";
    }
}
?>