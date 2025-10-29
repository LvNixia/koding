<?php
$a = readline("Masukkan angka: ");

if (!is_numeric($a)) {
    echo "Input harus berupa angka!\n";
    exit;
}

echo "Nilai yang kamu masukkan: $a\n";
?>