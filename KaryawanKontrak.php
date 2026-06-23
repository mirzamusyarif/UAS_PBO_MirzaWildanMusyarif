<?php
// KaryawanKontrak.php
require_once 'Karyawan.php';

class KaryawanKontrak extends Karyawan {
    private $durasiKontrakBulan;
    private $agensiPenyalur;

    public function __construct($id_karyawan, $nama_karyawan, $departemen, $hariKerjaMasuk, $gajiDasarPerHari, $durasiKontrakBulan, $agensiPenyalur) {
        parent::__construct($id_karyawan, $nama_karyawan, $departemen, $hariKerjaMasuk, $gajiDasarPerHari);
        $this->durasiKontrakBulan = $durasiKontrakBulan;
        $this->agensiPenyalur = $agensiPenyalur;
    }

    // Polimorfisme: Gaji dihitung normal sesuai hari kerja
    // Polimorfisme (Overriding)
    public function hitungGajiBersih() {
        return $this->hariKerjaMasuk * $this->gajiDasarPerHari;
    }

    // Polimorfisme: Menampilkan info spesifik
    public function tampilkanProfilKaryawan() {
        return "Durasi Kontrak: {$this->durasiKontrakBulan} Bulan | Agensi: {$this->agensiPenyalur}";
    }
}
?>