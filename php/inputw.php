<!DOCTYPE html>
<html>
<head>
    <title>Input Manual PHP</title>
</head>
<body>
    <form method="post">
        Nama: <input type="text" name="nama"><br>
        Umur: <input type="number" name="umur"><br>
        <input type="submit" value="Kirim">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // INPUT dari user
        $nama = $_POST["nama"];
        $umur = $_POST["umur"];

        // Simpan ke array
        $data = array("Nama" => $nama, "Umur" => $umur);

        // OUTPUT
        echo "<h3>Data yang dimasukkan:</h3>";
        foreach ($data as $key => $value) {
            echo $key . ": " . $value . "<br>";
        }
    }
    ?>
</body>
</html>