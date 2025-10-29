<?php
    echo "Aplikasi menhitung pajak \n";
    $a = readline("Masukkan nilai DPP: ");
    $b = readline("Masukkan nilai pajak (%): \n");
    $c = $a * ($b/100);
    $total = $a + $c;
    echo "Pajak: ".number_format($c)."\n";
    echo "Hasil: ".number_format($total);
    echo "\n";
?>