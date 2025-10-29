<?php
    $name = "Akbar Ramadhan";
    $name = null;

    define("NIM", null);

    const KELAS = null;

    // Pembatas
    echo "Nama: $name";
    echo "\n";
    echo "Nim: ".NIM;
    echo "\n";
    echo "Kelas: ".KELAS;
    echo "\n\n";

    // Cek data menggunakan is_null (pastikan variabel nya ada, jika tidak maka akan eror)
    echo "Apakah data null: ".is_null($name)."\n";
    echo "Apakah data null: ".is_null(NIM)."\n";
    var_dump(is_null(KELAS));
    var_dump(isset($name));
    echo "\n";

    // Cek data menggunakan isset (bisa di lakukan walau variabel nya tidak ada)
    // Contoh menghapus variabel menggunakan "unset"
    $lauk = "Nasi Goreng";
    unset ($lauk);
    // echo "Makan: $lauk";
    var_dump(isset($lauk));
?>