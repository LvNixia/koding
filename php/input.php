<?php
// INPUT manual dari terminal
$nama = readline("Masukkan nama: ");
$umur = readline("Masukkan umur: ");

// Simpan ke array
$data = array("Nama" => $nama, "Umur" => $umur);

// OUTPUT
echo "Data yang dimasukkan:\n";
foreach ($data as $key => $value) {
    echo $key . ": " . $value . "\n";
}
?>