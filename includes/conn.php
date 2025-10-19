<?php

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "portofolio";

    //membuat koneksi
    $conn = new mysqli($servername, $username, $password, $dbname);

    //periksa koneksi benar atau tidak
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    echo "Koneksi sukses";

?>
