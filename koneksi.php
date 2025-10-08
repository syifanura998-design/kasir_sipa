<?php
session_start();
$koneksi = mysqli_connect("localhost","root","","kasir_login");
if(!$koneksi){ die("Koneksi gagal: " . mysqli_connect_error()); }
?>
