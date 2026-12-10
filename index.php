<?php

declare(strict_types=1);

require_once 'Akademik.php';
require_once 'Mahasiswa.php';
require_once 'Produk.php';

echo "===== DATA MAHASISWA =====\n";

$m1 = new Mahasiswa(
    "24.24.033025",
    "Toni Pakansa",
    "Informatika",
    3.80
);

$m2 = new Mahasiswa(
    "24.24.033026",
    "Andi Saputra",
    "Sistem Informasi",
    3.40
);

$m3 = new Mahasiswa(
    "24.24.033027",
    "Budi Santoso",
    "Informatika",
    2.90
);

foreach ([$m1, $m2, $m3] as $mahasiswa) {
    echo $mahasiswa->info() . "\n";
    echo "Predikat: " . $mahasiswa->predikat()->label() . "\n";
    echo "-------------------------\n";
}

echo "\n===== FITUR STATIC =====\n";

echo "Jumlah objek Mahasiswa: "
    . Mahasiswa::getJumlahObject() . "\n";

echo "\n===== KONSTANTA KELAS =====\n";

echo "Batas maksimal SKS: "
    . Mahasiswa::BATAS_SKS . "\n";

echo "\n===== READONLY NIM =====\n";

echo "NIM mahasiswa: " . $m1->nim . "\n";

// Contoh error readonly:
// $m1->nim = "24.24.999999";
// Error: Cannot modify readonly property Mahasiswa::$nim

echo "\n===== ENUM SEMESTER =====\n";

$semesterAktif = Semester::GANJIL;

echo "Semester aktif: " . $semesterAktif->value . "\n";

echo "Pilihan semester:\n";
echo "- " . Semester::GANJIL->value . "\n";
echo "- " . Semester::GENAP->value . "\n";

echo "\n===== DATA PRODUK =====\n";

$produk1 = new Produk("Laptop", 7500000, 5);
$produk2 = new Produk("Mouse", 150000, 10);

echo $produk1->info() . "\n";
echo "Total nilai stok: Rp "
    . number_format($produk1->totalNilai(), 0, ',', '.') . "\n";

echo "-------------------------\n";

echo $produk2->info() . "\n";
echo "Total nilai stok: Rp "
    . number_format($produk2->totalNilai(), 0, ',', '.') . "\n";

?>
