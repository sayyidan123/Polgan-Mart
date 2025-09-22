<?php
// Commit 1 – Setup awal
$nama_barang = ["Indomie Kuah", "Le Mineral 600ml", "Suqro", "Beras 5kg", "Telur"];
$harga_barang = [3500, 5000, 12000, 55000, 20000];

echo "--POLGAN MART--\n\n";

// Commit 2 – Logika pembelian
$beli = [];
$jumlah = [];
$total = [];
$grandtotal = 0;

// Simulasi pembelian random (misal 5x belanja)
for ($i = 0; $i < 5; $i++) {
    $index = rand(0, count($nama_barang) - 1);  // pilih barang random
    $qty   = rand(1, 5);                        // jumlah random

    $beli[]   = $nama_barang[$index];
    $jumlah[] = $qty;
    $total[]  = $harga_barang[$index] * $qty;
}

// Commit 3 – Perhitungan total
foreach ($beli as $key => $barang) {
    echo $barang . " x " . $jumlah[$key] . " = Rp " . number_format($total[$key], 0, ',', '.') . "\n";
    $grandtotal += $total[$key];
}

// Commit 4 – Output akhir
echo "-----------------------\n";
echo "Total Belanja : Rp " . number_format($grandtotal, 0, ',', '.') . "\n";
echo "-----------------------\n";
?>