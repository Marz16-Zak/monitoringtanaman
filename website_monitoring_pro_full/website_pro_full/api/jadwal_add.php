<?php
include "koneksi.php";

if (!isset($_POST['jenis']) || !isset($_POST['waktu'])) {
    http_response_code(400);
    exit;
}

$jenis = $_POST['jenis'];
$waktu = $_POST['waktu'];

$query = "INSERT INTO jadwal (jenis, waktu) VALUES ('$jenis', '$waktu')";
mysqli_query($conn, $query);
