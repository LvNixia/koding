<?php
    $nama = array(
        0 => "Akbar",
        1 => "Ramadhan",
    );

    $name = [
        "id1" => "Akbar",
        "id2" => "Ramadhan",
        "alamat" => [
            "provinsi" => "jawa barat",
            "1" => "padakembang",
        ]
    ];

    print_r($nama);
    print_r($name);

    echo "Nama: $nama[0] ";
    echo "$name[id2] \n";
    echo "Alamat: ".$name["alamat"]["provinsi"]." ".$name["alamat"][1];
    echo "\n";
    echo "Alamat: {$name['alamat']['provinsi']} {$name['alamat'][1]}";
?>