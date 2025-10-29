<?php
    $angka = array(1, 2, 3, 4);
    var_dump($angka);

    $nama = array("Akbar", "Ramadhan");
    var_dump($nama);

    $data = array("Akbar Ramadhan", 24);
    var_dump($data);
    
    $makan = ["Nasi Goreng", "Mie Goreng"];
    echo $makan[0]."\n";

    $makan = ["Nasi Goreng", "Mie Goreng"];
    $makan[1] = "Kwetiau Goreng"; // Mengubah data index ke 1
    $makan[] = "Bakso"; // Menambah data di index paling belakang
    print_r($makan);

    unset ($makan[2]); // Hapus data di index 2
    print_r($makan);
    var_dump(count($makan)); // Menampilkan jumlah data di array

    /* 
    Operasi				        Keterangan
    $array[index]			    Mengakses data di array pada nomor index
    $array[index] = value	    Mengubah data di array pada nomor index dengan value baru
    $array[] = value		    Menambah data di array pada posisi paling belakang
    unset($array[index])	    Menghapus data di array, index otomatis hilang dari array
    count($array)			    Mengambil total data di array
    */
?>