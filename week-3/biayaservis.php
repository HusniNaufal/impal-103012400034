<?php

echo "=== Program Penghitung Biaya Servis Komputer ===\n";

// 1. Ambil Input dari User
$jumlahKomputer = (int)readline("Masukkan jumlah komputer: ");
$jumlahPeripheral = (int)readline("Masukkan jumlah peripheral: ");

echo "Apakah servis dilakukan di jam kerja? (y/n): ";
$isBusinessHoursInput = strtolower(trim(readline()));
$isBusinessHours = ($isBusinessHoursInput === 'y');

echo "Apakah pelanggan antar-jemput sendiri? (y/n): ";
$isDropOffInput = strtolower(trim(readline()));
$isDropOff = ($isDropOffInput === 'y');

// 2. Inisialisasi Biaya Dasar
$baseFee = 0;
$additionalFee = 0;

if ($jumlahKomputer == 1 || $jumlahKomputer == 2) {
    $baseFee = 50;
    $additionalFee = 0;
} elseif ($jumlahKomputer >= 3 && $jumlahKomputer <= 10) {
    $baseFee = 100;
    $additionalFee = 10 * $jumlahPeripheral;
} elseif ($jumlahKomputer > 10) {
    $baseFee = 500;
    $additionalFee = 10 * $jumlahPeripheral;
}

// 3. Diluar jam kerja (Base fee dikali 2)
if (!$isBusinessHours) {
    $baseFee *= 2;
}

// 4. Antar-jemput sendiri (Base fee dikurangi setengah)
if ($isDropOff) {
    $baseFee /= 2;
}

// 5. Total Akhir
$totalBiaya = $baseFee + $additionalFee;

// 6. Tampilkan Hasil
echo "\n------------------------------------------\n";
echo "Rincian Biaya:\n";
echo "- Base Fee Akhir       : $" . $baseFee . "\n";
echo "- Additional Fee Total : $" . $additionalFee . "\n";
echo "==========================================\n";
echo "TOTAL BIAYA SERVIS     : $" . $totalBiaya . "\n";
echo "------------------------------------------\n";