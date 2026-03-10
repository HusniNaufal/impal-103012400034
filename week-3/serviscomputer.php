<?php
// Simulasi Data ACCOUNTS
$ACCOUNTS = [
    "101" => "valid",
    "102" => "invalid",
    "103" => "valid"
];

function prosesServis($accountNumber, $amountOfSale) {
    global $ACCOUNTS;

    if (isset($ACCOUNTS[$accountNumber]) && $ACCOUNTS[$accountNumber] === "valid") {
        echo "=== INVOICE ===\n";
        echo "Account Number : " . $accountNumber . "\n";
        echo "Amount of Sale : Rp " . number_format($amountOfSale, 0, ',', '.') . "\n";
        echo "================\n";
    } else {
        echo "Akun Tidak Ditemukan!\n";
    }
}

echo "Masukkan Account Number: ";
$acc = trim(fgets(STDIN));
echo "Masukkan Jumlah Penjualan: ";
$amount = (float)trim(fgets(STDIN));

prosesServis($acc, $amount);