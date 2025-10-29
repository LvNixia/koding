<?php
    echo "Nama: ";
    echo 'Akbar Ramadhan';
    echo "\n";

    echo "Alamat: ";
    echo "Rancapaku\t Tasikmalaya\n\n";

    echo <<<AKBAR
    Selamat belajar PHP
    Ini adalah contoh string yang sangat panjang menggunakan heredoc
    Jadi gak perlu ketik ENTER secara manual
    AKBAR;
    echo "\n\n";

    echo <<<'AKBAR'
    Selamat belajar PHP
    Ini adalah contoh string yang sangat panjang menggunakan heredoc
    Jadi gak perlu ketik ENTER secara manual
    AKBAR;
?>