<?php
require 'koneksi.php';


if (isset($_POST['submit'])) {

    $nama     = $koneksi->real_escape_string($_POST['nama']);
    $email    = $koneksi->real_escape_string($_POST['email']);
    $komentar = $koneksi->real_escape_string($_POST['komentar']);

    $sql = "INSERT INTO tamu (nama, email, komentar)
            VALUES ('$nama', '$email', '$komentar')";

    $query = $koneksi->query($sql);

 
    if ($query) {
        header("Location: index.php"); 
    } else {
        echo "Gagal menyimpan data. Error: " . $koneksi->error;
    }
}
?>
